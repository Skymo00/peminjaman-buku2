<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    public const FINE_PER_DAY = 5000;

    protected $fillable = [
        'borrowing_id',
        'user_id',
        'days_late',
        'amount_per_day',
        'total_amount',
        'is_paid',
        'paid_at',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'amount_per_day' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markAsPaid(string $paymentMethod = 'cash'): void
    {
        $this->update([
            'is_paid' => true,
            'paid_at' => now(),
            'payment_method' => $paymentMethod,
        ]);

        ActivityLog::log(
            'FINE_PAID',
            "Membayar denda peminjaman buku - Rp " . number_format($this->total_amount, 0),
            Fine::class,
            $this->id,
            ['is_paid' => false],
            ['is_paid' => true],
        );
    }

    public static function calculateFine(Borrowing $borrowing): int
    {
        $dueDate = $borrowing->due_date;
        $referenceDate = $borrowing->returned_at ?: today();

        if ($referenceDate <= $dueDate) {
            return 0;
        }

        $daysLate = $dueDate->diffInDays($referenceDate);

        return $daysLate * self::FINE_PER_DAY;
    }

    public static function createOrUpdateFine(Borrowing $borrowing): ?self
    {
        $amount = self::calculateFine($borrowing);
        $existingFine = self::query()
            ->where('borrowing_id', $borrowing->id)
            ->first();

        if ($amount === 0) {
            if ($existingFine && ! $existingFine->is_paid) {
                $existingFine->delete();
            }

            return null;
        }

        $referenceDate = $borrowing->returned_at ?: today();
        $days = $borrowing->due_date->diffInDays($referenceDate);
        $payload = [
            'user_id' => $borrowing->user_id,
            'days_late' => $days,
            'amount_per_day' => self::FINE_PER_DAY,
            'total_amount' => $amount,
        ];

        if ($existingFine) {
            if ($existingFine->is_paid && $borrowing->status === 'dipinjam') {
                return $existingFine;
            }

            $existingFine->update($payload);

            return $existingFine->fresh();
        }

        $fine = self::create([
            'borrowing_id' => $borrowing->id,
            ...$payload,
        ]);

        ActivityLog::log(
            'FINE_CREATED',
            "Denda keterlambatan dibuat untuk transaksi #{$borrowing->code} - Rp " . number_format($fine->total_amount, 0),
            self::class,
            $fine->id,
            null,
            [
                'borrowing_id' => $borrowing->id,
                'user_id' => $borrowing->user_id,
                'days_late' => $days,
                'total_amount' => $amount,
            ],
        );

        return $fine;
    }

    public static function syncOutstandingFines(): void
    {
        Borrowing::query()
            ->with('fine')
            ->where('status', 'dipinjam')
            ->where(function ($query) {
                $query->whereDate('due_date', '<', today())
                    ->orWhereHas('fine');
            })
            ->chunkById(100, function ($borrowings) {
                foreach ($borrowings as $borrowing) {
                    self::createOrUpdateFine($borrowing);
                }
            });
    }

    public static function getPendingFines($userId)
    {
        return self::where('user_id', $userId)
            ->where('is_paid', false)
            ->with('borrowing.book')
            ->get();
    }

    public static function getTotalUnpaidFines($userId): int
    {
        return (int) self::where('user_id', $userId)
            ->where('is_paid', false)
            ->sum('total_amount');
    }
}
