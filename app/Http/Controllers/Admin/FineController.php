<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Fine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FineController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = trim((string) $request->query('status', 'unpaid'));

        Fine::syncOutstandingFines();

        $fines = Fine::query()
            ->with(['user', 'borrowing.book'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('user', fn ($userQuery) => $userQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%"))
                        ->orWhereHas('borrowing.book', fn ($bookQuery) => $bookQuery
                            ->where('title', 'like', "%{$search}%"));
                });
            })
            ->when($status === 'unpaid', fn ($query) => $query->where('is_paid', false))
            ->when($status === 'paid', fn ($query) => $query->where('is_paid', true))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.fines_index', compact('fines', 'search', 'status'));
    }

    public function show(Fine $fine): View
    {
        Fine::createOrUpdateFine($fine->borrowing);

        return view('admin.fines_show', ['fine' => $fine->load(['user', 'borrowing.book'])]);
    }

    public function markAsPaid(Request $request, Fine $fine): RedirectResponse
    {
        if ($fine->is_paid) {
            return redirect()
                ->route('admin.fines.index')
                ->with('error', 'Denda ini sudah berstatus lunas.');
        }

        if ($fine->borrowing->status === 'dipinjam') {
            return redirect()
                ->route('admin.fines.index')
                ->with('error', 'Denda belum bisa dilunasi sebelum buku dikembalikan.');
        }

        $validated = $request->validate([
            'payment_method' => ['nullable', 'in:cash,transfer,check'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $paidAt = now();
        $paymentMethod = $validated['payment_method'] ?? 'cash';

        $fine->update([
            'is_paid' => true,
            'paid_at' => $paidAt,
            'payment_method' => $paymentMethod,
            'notes' => $validated['notes'] ?? $fine->notes,
        ]);

        ActivityLog::log(
            'FINE_PAID',
            "Pembayaran denda - Rp " . number_format($fine->total_amount, 0) . " oleh {$fine->user->name}",
            Fine::class,
            $fine->id,
            ['is_paid' => false],
            ['is_paid' => true, 'paid_at' => $paidAt, 'payment_method' => $paymentMethod],
        );

        return redirect()
            ->route('admin.fines.index')
            ->with('success', 'Denda berhasil ditandai sebagai lunas.');
    }

    public function destroy(Fine $fine): RedirectResponse
    {
        ActivityLog::log(
            'FINE_DELETED',
            "Penghapusan data denda - Rp " . number_format($fine->total_amount, 0),
            Fine::class,
            $fine->id,
            [
                'user_id' => $fine->user_id,
                'borrowing_id' => $fine->borrowing_id,
                'total_amount' => $fine->total_amount,
            ],
            null,
        );

        $fine->delete();

        return redirect()
            ->route('admin.fines.index')
            ->with('success', 'Data denda berhasil dihapus.');
    }
}
