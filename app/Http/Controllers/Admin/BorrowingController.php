<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = trim((string) $request->query('status'));

        Fine::syncOutstandingFines();

        $borrowings = Borrowing::query()
            ->with(['user', 'book', 'fine'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($memberQuery) => $memberQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%"))
                        ->orWhereHas('book', fn ($bookQuery) => $bookQuery
                            ->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['dipinjam', 'dikembalikan'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.borrowings.index', compact('borrowings', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.borrowings.create', [
            'borrowing' => new Borrowing([
                'borrowed_at' => now()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'status' => 'dipinjam',
            ]),
            'members' => $this->memberOptions(),
            'books' => $this->bookOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBorrowing($request);

        if (! $this->bookHasAvailableCopy((int) $validated['book_id'])) {
            return back()
                ->withErrors(['book_id' => 'Stok buku sedang habis untuk transaksi baru.'])
                ->withInput();
        }

        $borrowing = Borrowing::create([
            ...$validated,
            'code' => Borrowing::generateCode(),
            'status' => 'dipinjam',
            'returned_at' => null,
            'return_notes' => null,
        ]);

        $book = Book::find($validated['book_id']);
        ActivityLog::log(
            'BORROWING_CREATED',
            "Membuat peminjaman buku '{$book->title}' oleh {$borrowing->user->name}",
            Borrowing::class,
            $borrowing->id,
            null,
            [
                'book_id' => $book->id,
                'user_id' => $borrowing->user_id,
                'due_date' => $borrowing->due_date,
            ],
        );

        return redirect()
            ->route('admin.borrowings.index')
            ->with('success', 'Transaksi peminjaman berhasil ditambahkan.');
    }

    public function edit(Borrowing $borrowing): View
    {
        return view('admin.borrowings.edit', [
            'borrowing' => $borrowing->load(['user', 'book']),
            'members' => $this->memberOptions(),
            'books' => $this->bookOptions(),
        ]);
    }

    public function update(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'siswa')],
            'book_id' => ['required', 'exists:books,id'],
            'borrowed_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrowed_at'],
            'status' => ['required', Rule::in(['dipinjam', 'dikembalikan'])],
            'returned_at' => ['nullable', 'date', 'after_or_equal:borrowed_at'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'return_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['status'] === 'dikembalikan' && blank($validated['returned_at'] ?? null)) {
            $validated['returned_at'] = now()->toDateString();
        }

        if ($validated['status'] === 'dipinjam') {
            $validated['returned_at'] = null;
            $validated['return_notes'] = null;

            if (! $this->bookHasAvailableCopy((int) $validated['book_id'], $borrowing)) {
                return back()
                    ->withErrors(['book_id' => 'Stok buku tidak cukup untuk transaksi ini.'])
                    ->withInput();
            }
        }

        $oldStatus = $borrowing->status;
        $borrowing->update($validated);
        $borrowing = $borrowing->fresh(['book', 'user']);
        $fine = Fine::createOrUpdateFine($borrowing);

        if ($oldStatus === 'dipinjam' && $validated['status'] === 'dikembalikan') {
            $book = $borrowing->book;
            ActivityLog::log(
                'BORROWING_RETURNED',
                "Pengembalian buku '{$book->title}' oleh {$borrowing->user->name}",
                Borrowing::class,
                $borrowing->id,
                ['status' => $oldStatus],
                [
                    'status' => $validated['status'],
                    'returned_at' => $validated['returned_at'],
                    'fine_total' => $fine?->total_amount,
                ],
            );
        } else {
            ActivityLog::log(
                'BORROWING_UPDATED',
                "Pembaruan data peminjaman #{$borrowing->code}",
                Borrowing::class,
                $borrowing->id,
                ['status' => $oldStatus],
                [
                    'status' => $validated['status'],
                    'returned_at' => $validated['returned_at'] ?? null,
                    'fine_total' => $fine?->total_amount,
                ],
            );
        }

        return redirect()
            ->route('admin.borrowings.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        $book = $borrowing->book;
        ActivityLog::log(
            'BORROWING_DELETED',
            "Penghapusan data peminjaman #{$borrowing->code} - {$book->title}",
            Borrowing::class,
            $borrowing->id,
            [
                'code' => $borrowing->code,
                'book_id' => $book->id,
                'user_id' => $borrowing->user_id,
            ],
            null,
        );

        $borrowing->delete();

        return redirect()
            ->route('admin.borrowings.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validateBorrowing(Request $request): array
    {
        return $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'siswa')],
            'book_id' => ['required', 'exists:books,id'],
            'borrowed_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrowed_at'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function memberOptions()
    {
        return User::query()
            ->where('role', 'siswa')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    private function bookOptions()
    {
        return Book::query()
            ->withCount('activeBorrowings')
            ->orderBy('title')
            ->get();
    }

    private function bookHasAvailableCopy(int $bookId, ?Borrowing $ignoreBorrowing = null): bool
    {
        $book = Book::query()->withCount('activeBorrowings')->findOrFail($bookId);
        $activeCount = $book->active_borrowings_count;

        if (
            $ignoreBorrowing &&
            $ignoreBorrowing->status === 'dipinjam' &&
            $ignoreBorrowing->book_id === $bookId
        ) {
            $activeCount--;
        }

        return $book->stock > $activeCount;
    }
}
