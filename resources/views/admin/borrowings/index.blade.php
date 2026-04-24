@extends('layouts.app')

@section('title', 'Data Transaksi')
@section('pageEyebrow', 'Admin / Transaksi')
@section('pageTitle', 'Kelola Transaksi')
@section('pageSubtitle', 'Pantau peminjaman, pengembalian, dan pencarian transaksi tertentu.')

@section('pageActions')
    <a href="{{ route('admin.borrowings.create') }}" class="button button-primary">Tambah Transaksi</a>
@endsection

@section('content')
    <section class="panel" data-reveal>
        <form method="GET" class="toolbar toolbar-wide">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari kode, user, atau buku">
            <select name="status">
                <option value="">Semua status</option>
                <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
                <option value="dikembalikan" @selected($status === 'dikembalikan')>Dikembalikan</option>
            </select>
            <div class="button-row">
                <button type="submit" class="button button-secondary">Cari</button>
                <a href="{{ route('admin.borrowings.index') }}" class="button button-ghost">Reset</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                        <tr>
                            <th>Kode</th>
                            <th>User</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->code }}</td>
                            <td>{{ $borrowing->user->name }}</td>
                            <td>{{ $borrowing->book->title }}</td>
                            <td>{{ $borrowing->borrowed_at->format('d/m/Y') }}</td>
                            <td>{{ $borrowing->due_date->format('d/m/Y') }}</td>
                            <td>{{ $borrowing->returned_at?->format('d/m/Y') ?: '-' }}</td>
                            <td><span class="badge {{ $borrowing->status === 'dipinjam' ? 'badge-warning' : 'badge-success' }}">{{ ucfirst($borrowing->status) }}</span></td>
                            <td>
                                @if ($borrowing->fine)
                                    <strong>Rp {{ number_format($borrowing->fine->total_amount, 0, ',', '.') }}</strong><br>
                                    <span class="badge {{ $borrowing->fine->is_paid ? 'badge-success' : 'badge-danger' }}">
                                        {{ $borrowing->fine->is_paid ? 'Lunas' : 'Belum Lunas' }}
                                    </span>
                                @elseif ($borrowing->status === 'dikembalikan')
                                    <span class="muted">Tidak ada</span>
                                @else
                                    <span class="muted">Menunggu kembali</span>
                                @endif
                            </td>
                            <td class="action-cell">
                                <a href="{{ route('admin.borrowings.edit', $borrowing) }}" class="button button-small button-secondary">Edit</a>
                                <form action="{{ route('admin.borrowings.destroy', $borrowing) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button button-small button-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-cell">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $borrowings->links() }}
    </section>
@endsection
