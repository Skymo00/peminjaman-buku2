<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'book_id',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
        'notes',
        'return_notes',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_date' => 'date',
            'returned_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'dipinjam');
    }

    public function isReturned(): bool
    {
        return $this->status === 'dikembalikan';
    }

    public static function generateCode(): string
    {
        do {
            $code = 'TRX-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
        } while (self::query()->where('code', $code)->exists());

        return $code;
    }
}
