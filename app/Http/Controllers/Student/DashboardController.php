<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search'));

        Fine::syncOutstandingFines();

        $books = Book::query()
            ->withCount('activeBorrowings')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('student.dashboard', [
            'search' => $search,
            'books' => $books,
            'defaultDueDate' => now()->addDays(7)->toDateString(),
            'activeBorrowings' => $user->borrowings()
                ->with('book')
                ->where('status', 'dipinjam')
                ->latest()
                ->get(),
            'pendingFines' => $user->fines()
                ->with('borrowing.book')
                ->where('is_paid', false)
                ->latest()
                ->get(),
            'totalUnpaidFines' => (int) $user->fines()
                ->where('is_paid', false)
                ->sum('total_amount'),
            'borrowHistory' => $user->borrowings()
                ->with(['book', 'fine'])
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }
}
