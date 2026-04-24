@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('pageEyebrow', 'Admin')
@section('pageTitle', 'Dashboard Admin')
@section('pageSubtitle', 'Pusat kontrol untuk kelola data buku, user, dan transaksi perpustakaan.')

@section('pageActions')
    <a href="{{ route('admin.borrowings.create') }}" class="button button-primary">Tambah Transaksi</a>
@endsection

@section('content')
    <section class="stats-grid" data-reveal>
        <article class="stat-card">
            <span>Total Buku</span>
            <strong>{{ $stats['books'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Total User</span>
            <strong>{{ $stats['members'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Pinjaman Aktif</span>
            <strong>{{ $stats['activeBorrowings'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Sudah Kembali</span>
            <strong>{{ $stats['returnedBorrowings'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Denda Belum Lunas</span>
            <strong>{{ $stats['unpaidFines'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Total Denda Aktif</span>
            <strong>Rp {{ number_format($stats['unpaidFineAmount'], 0, ',', '.') }}</strong>
        </article>
    </section>

    <section class="content-grid three-cols">
        <article class="panel" data-reveal>
            <p class="eyebrow">Menu Buku</p>
            <h2>Kelola Data Buku</h2>
            <p class="muted">Tambah, ubah, cari, dan hapus data buku beserta stok serta lokasi rak.</p>
            <a href="{{ route('admin.books.index') }}" class="button button-secondary">Buka Data Buku</a>
        </article>

        <article class="panel" data-reveal>
            <p class="eyebrow">Menu User</p>
            <h2>Kelola User</h2>
            <p class="muted">Atur data siswa, status aktif, serta identitas user perpustakaan.</p>
            <a href="{{ route('admin.members.index') }}" class="button button-secondary">Buka Kelola User</a>
        </article>

        <article class="panel" data-reveal>
            <p class="eyebrow">Menu Transaksi</p>
            <h2>CRUD Transaksi</h2>
            <p class="muted">Buat transaksi baru, ubah status pengembalian, dan telusuri riwayat pinjaman.</p>
            <a href="{{ route('admin.borrowings.index') }}" class="button button-secondary">Buka Transaksi</a>
        </article>
    </section>

    <section class="content-grid two-cols">
        <article class="panel" data-reveal>
            <div class="section-head">
                <div>
                    <p class="eyebrow">Transaksi Terbaru</p>
                    <h2>Aktivitas peminjaman terakhir</h2>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>User</th>
                            <th>Buku</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestBorrowings as $borrowing)
                            <tr>
                                <td>{{ $borrowing->code }}</td>
                                <td>{{ $borrowing->user->name }}</td>
                                <td>{{ $borrowing->book->title }}</td>
                                <td><span class="badge {{ $borrowing->status === 'dipinjam' ? 'badge-warning' : 'badge-success' }}">{{ ucfirst($borrowing->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-cell">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="panel" data-reveal>
            <div class="section-head">
                <div>
                    <p class="eyebrow">User Baru</p>
                    <h2>Data siswa terbaru</h2>
                </div>
            </div>

            <div class="member-list">
                @forelse ($latestMembers as $member)
                    <div class="member-row">
                        <div>
                            <strong>{{ $member->name }}</strong>
                            <p>{{ $member->username }} - {{ $member->class_name }}</p>
                        </div>
                        <span class="badge {{ $member->is_active ? 'badge-success' : 'badge-muted' }}">
                            {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                @empty
                    <p class="muted">Belum ada user.</p>
                @endforelse
            </div>
        </article>
    </section>

    <section class="panel" data-reveal>
        <div class="section-head">
            <div>
                <p class="eyebrow">Denda Terbaru</p>
                <h2>Denda yang masih perlu ditindaklanjuti</h2>
            </div>
            <a href="{{ route('admin.fines.index') }}" class="button button-secondary">Buka Kelola Denda</a>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Buku</th>
                        <th>Terlambat</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestUnpaidFines as $fine)
                        <tr>
                            <td>{{ $fine->user->name }}</td>
                            <td>{{ $fine->borrowing->book->title }}</td>
                            <td>{{ $fine->days_late }} hari</td>
                            <td>Rp {{ number_format($fine->total_amount, 0, ',', '.') }}</td>
                            <td><span class="badge badge-danger">Belum Lunas</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">Belum ada denda yang menunggu pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel" data-reveal>
        <div class="section-head">
            <div>
                <p class="eyebrow">Log Aktivitas</p>
                <h2>Aktivitas sistem terbaru</h2>
            </div>
            <a href="{{ route('admin.activity-logs.index') }}" class="button button-secondary">Lihat Semua Log</a>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aktivitas</th>
                        <th>User</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestActivityLogs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge badge-muted">{{ $log->activity }}</span></td>
                            <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                            <td>{{ $log->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-cell">Belum ada log aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
