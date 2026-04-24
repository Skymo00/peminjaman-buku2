<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        Fine::syncOutstandingFines();

        return view('admin.dashboard', [
            'stats' => [
                'books' => Book::count(),
                'members' => User::where('role', 'siswa')->count(),
                'activeBorrowings' => Borrowing::active()->count(),
                'returnedBorrowings' => Borrowing::where('status', 'dikembalikan')->count(),
                'unpaidFines' => Fine::where('is_paid', false)->count(),
                'unpaidFineAmount' => (int) Fine::where('is_paid', false)->sum('total_amount'),
            ],
            'latestBorrowings' => Borrowing::query()
                ->with(['user', 'book', 'fine'])
                ->latest()
                ->take(6)
                ->get(),
            'latestUnpaidFines' => Fine::query()
                ->with(['user', 'borrowing.book'])
                ->where('is_paid', false)
                ->latest()
                ->take(6)
                ->get(),
            'latestMembers' => User::query()
                ->where('role', 'siswa')
                ->latest()
                ->take(6)
                ->get(),
            'latestActivityLogs' => ActivityLog::query()
                ->with('user')
                ->latest()
                ->take(6)
                ->get(),
        ]);
    }
}
