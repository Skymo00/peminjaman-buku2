<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $book = Book::query()->withCount('activeBorrowings')->findOrFail($validated['book_id']);

        if ($book->available_stock < 1) {
            return back()->with('error', 'Maaf, stok buku sedang habis.');
        }

        $borrowing = Borrowing::create([
            'code' => Borrowing::generateCode(),
            'user_id' => $request->user()->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->toDateString(),
            'due_date' => $validated['due_date'],
            'status' => 'dipinjam',
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLog::log(
            'BORROWING_CREATED',
            "Peminjaman buku '{$book->title}' oleh {$request->user()->name}",
            Borrowing::class,
            $borrowing->id,
            null,
            [
                'book_id' => $book->id,
                'user_id' => $request->user()->id,
                'due_date' => $borrowing->due_date,
            ],
        );

        return redirect()
            ->route('student.dashboard')
            ->with('success', 'Peminjaman buku berhasil dibuat.');
    }

    public function returnBook(Request $request, Borrowing $borrowing): RedirectResponse
    {
        abort_unless($borrowing->user_id === $request->user()->id, 403);

        if ($borrowing->isReturned()) {
            return back()->with('error', 'Buku ini sudah pernah dikembalikan.');
        }

        $validated = $request->validate([
            'return_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $borrowing->update([
            'status' => 'dikembalikan',
            'returned_at' => now()->toDateString(),
            'return_notes' => $validated['return_notes'] ?? null,
        ]);

        $borrowing = $borrowing->fresh(['book']);
        $fine = Fine::createOrUpdateFine($borrowing);

        ActivityLog::log(
            'BORROWING_RETURNED',
            "Pengembalian buku '{$borrowing->book->title}' oleh {$request->user()->name}",
            Borrowing::class,
            $borrowing->id,
            ['status' => 'dipinjam'],
            [
                'status' => 'dikembalikan',
                'returned_at' => $borrowing->returned_at,
                'fine_total' => $fine?->total_amount,
            ],
        );

        $message = 'Pengembalian buku berhasil dilakukan.';

        if ($fine) {
            $message .= ' Terdapat denda keterlambatan Rp '.number_format((float) $fine->total_amount, 0, ',', '.').'.';
        }

        return redirect()
            ->route('student.dashboard')
            ->with('success', $message);
    }
}
