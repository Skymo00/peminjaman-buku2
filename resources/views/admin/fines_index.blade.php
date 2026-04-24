@extends('layouts.app')

@section('title', 'Data Denda')
@section('pageEyebrow', 'Admin / Denda')
@section('pageTitle', 'Kelola Denda')
@section('pageSubtitle', 'Pantau denda keterlambatan pengembalian buku dan pembayaran.')

@section('content')
    <section class="panel" data-reveal>
        <form method="GET" class="toolbar toolbar-wide">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari user atau buku">
            <select name="status">
                <option value="unpaid" @selected($status === 'unpaid')>Belum Lunas</option>
                <option value="paid" @selected($status === 'paid')>Sudah Lunas</option>
                <option value="">Semua</option>
            </select>
            <div class="button-row">
                <button type="submit" class="button button-secondary">Cari</button>
                <a href="{{ route('admin.fines.index') }}" class="button button-ghost">Reset</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Buku</th>
                        <th>Hari Terlambat</th>
                        <th>Jumlah Denda</th>
                        <th>Status Buku</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fines as $fine)
                        <tr>
                            <td>{{ $fine->user->name }}</td>
                            <td>{{ $fine->borrowing->book->title }}</td>
                            <td>{{ $fine->days_late }} hari</td>
                            <td><strong>Rp {{ number_format($fine->total_amount, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge {{ $fine->borrowing->status === 'dikembalikan' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $fine->borrowing->status === 'dikembalikan' ? 'Sudah Kembali' : 'Masih Dipinjam' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $fine->is_paid ? 'badge-success' : 'badge-danger' }}">
                                    {{ $fine->is_paid ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                            </td>
                            <td>{{ $fine->paid_at?->format('d/m/Y H:i') ?: '-' }}</td>
                            <td class="action-cell">
                                <a href="{{ route('admin.fines.show', $fine) }}" class="button button-small button-secondary">Detail</a>
                                @if (!$fine->is_paid && $fine->borrowing->status === 'dikembalikan')
                                    <form action="{{ route('admin.fines.mark-as-paid', $fine) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="payment_method" value="cash">
                                        <button type="submit" class="button button-small button-success" onclick="return confirm('Tandai denda ini sebagai lunas?')">Lunas</button>
                                    </form>
                                @elseif (!$fine->is_paid)
                                    <span class="muted">Menunggu buku dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-cell">Belum ada denda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $fines->links() }}
    </section>
@endsection
