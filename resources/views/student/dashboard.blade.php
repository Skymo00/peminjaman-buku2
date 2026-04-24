@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('pageEyebrow', 'Siswa')
@section('pageTitle', 'Dashboard Siswa')
@section('pageSubtitle', 'Cari buku, lakukan peminjaman, dan kembalikan buku yang sedang Anda pinjam.')

@section('content')
    <section class="stats-grid" data-reveal>
        <article class="stat-card">
            <span>Pinjaman Aktif</span>
            <strong>{{ $activeBorrowings->count() }}</strong>
        </article>
        <article class="stat-card">
            <span>Denda Belum Lunas</span>
            <strong>{{ $pendingFines->count() }}</strong>
        </article>
        <article class="stat-card">
            <span>Total Denda</span>
            <strong>Rp {{ number_format($totalUnpaidFines, 0, ',', '.') }}</strong>
        </article>
        <article class="stat-card">
            <span>Riwayat Transaksi</span>
            <strong>{{ $borrowHistory->count() }}</strong>
        </article>
    </section>

    <section class="panel" data-reveal>
        <div class="section-head">
            <div>
                <p class="eyebrow">Peminjaman Buku</p>
                <h2>Cari koleksi dan pinjam langsung</h2>
            </div>
        </div>

        <form method="GET" class="toolbar">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari buku berdasarkan judul, penulis, atau kategori">
            <div class="button-row">
                <button type="submit" class="button button-secondary">Cari</button>
                <a href="{{ route('student.dashboard') }}" class="button button-ghost">Reset</a>
            </div>
        </form>

        <div class="book-grid">
            @forelse ($books as $book)
                <article class="book-card">
                    <a href="{{ route('student.books.show', $book) }}" class="book-card-link">
                        <div class="book-cover-frame">
                            @if ($book->cover_image_url)
                                <img src="{{ $book->cover_image_url }}" alt="Cover {{ $book->title }}" class="book-cover-image">
                            @else
                                <div class="book-cover-placeholder">
                                    <span>{{ strtoupper(substr($book->title, 0, 1)) }}</span>
                                    <small>Tanpa Cover</small>
                                </div>
                            @endif
                        </div>
                        <span class="book-badge">{{ $book->category ?: 'Umum' }}</span>
                        <h3>{{ $book->title }}</h3>
                        <p class="muted">{{ $book->author }}</p>
                        <p class="muted">Rak: {{ $book->shelf_code ?: '-' }}</p>
                        <p class="muted">Tersedia: {{ $book->available_stock }} dari {{ $book->stock }}</p>
                    </a>

                    <form action="{{ route('student.borrowings.store') }}" method="POST" class="inline-form">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <input type="date" name="due_date" min="{{ now()->toDateString() }}" value="{{ old('due_date', $defaultDueDate) }}" aria-label="Tanggal pengembalian untuk {{ $book->title }}">
                        <textarea name="notes" rows="2" placeholder="Catatan pinjam (opsional)"></textarea>
                        <button type="submit" class="button button-primary" {{ $book->available_stock < 1 ? 'disabled' : '' }}>
                            {{ $book->available_stock < 1 ? 'Stok Habis' : 'Pinjam Buku' }}
                        </button>
                    </form>
                </article>
            @empty
                <p class="muted">Tidak ada buku yang sesuai pencarian.</p>
            @endforelse
        </div>

        {{ $books->links() }}
    </section>

    <section class="panel {{ $pendingFines->isNotEmpty() ? 'panel-accent' : '' }}" data-reveal>
        <div class="section-head">
            <div>
                <p class="eyebrow">Denda</p>
                <h2>Ringkasan denda Anda</h2>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Terlambat</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingFines as $fine)
                        <tr>
                            <td>{{ $fine->borrowing->book->title }}</td>
                            <td>{{ $fine->days_late }} hari</td>
                            <td><strong>Rp {{ number_format($fine->total_amount, 0, ',', '.') }}</strong></td>
                            <td><span class="badge badge-danger">Menunggu Pembayaran</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-cell">Belum ada denda yang perlu dibayar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="content-grid two-cols">
        <article class="panel" data-reveal>
            <div class="section-head">
                <div>
                    <p class="eyebrow">Pinjaman Aktif</p>
                    <h2>Buku yang sedang dipinjam</h2>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activeBorrowings as $borrowing)
                            <tr>
                                <td>{{ $borrowing->book->title }}</td>
                                <td>{{ $borrowing->borrowed_at->format('d/m/Y') }}</td>
                                <td>{{ $borrowing->due_date->format('d/m/Y') }}</td>
                                <td>
                                    <form action="{{ route('student.borrowings.return', $borrowing) }}" method="POST" class="return-form">
                                        @csrf
                                        @method('PATCH')
                                        <textarea name="return_notes" rows="2" placeholder="Catatan pengembalian (opsional)"></textarea>
                                        <button type="submit" class="button button-small button-secondary">Kembalikan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-cell">Belum ada pinjaman aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="panel" data-reveal>
            <div class="section-head">
                <div>
                    <p class="eyebrow">Riwayat</p>
                    <h2>Riwayat transaksi Anda</h2>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Buku</th>
                            <th>Status</th>
                            <th>Kembali</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($borrowHistory as $history)
                            <tr>
                                <td>{{ $history->code }}</td>
                                <td>{{ $history->book->title }}</td>
                                <td><span class="badge {{ $history->status === 'dipinjam' ? 'badge-warning' : 'badge-success' }}">{{ ucfirst($history->status) }}</span></td>
                                <td>{{ $history->returned_at?->format('d/m/Y') ?: '-' }}</td>
                                <td>
                                    @if ($history->fine)
                                        <strong>Rp {{ number_format($history->fine->total_amount, 0, ',', '.') }}</strong><br>
                                        <span class="badge {{ $history->fine->is_paid ? 'badge-success' : 'badge-danger' }}">
                                            {{ $history->fine->is_paid ? 'Lunas' : 'Belum Lunas' }}
                                        </span>
                                    @elseif ($history->status === 'dikembalikan')
                                        <span class="muted">Tidak ada</span>
                                    @else
                                        <span class="muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-cell">Riwayat masih kosong.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>
@endsection
