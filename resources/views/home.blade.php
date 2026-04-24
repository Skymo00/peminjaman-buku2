@extends('layouts.app')

@section('title', 'Perpustakaan Digital Sekolah')

@section('content')
    <section class="hero-grid hero-grid-single">
        <div class="hero-copy panel panel-hero" data-reveal>
            <p class="eyebrow">Sesuai Flowmap Tugas</p>
            <h1>Aplikasi peminjaman buku untuk admin perpustakaan dan siswa.</h1>
            <p class="lead">
                Sistem ini dibuat untuk berjalan di localhost sekolah dengan alur login terpisah,
                pendaftaran user, pengelolaan data buku, transaksi, peminjaman, dan pengembalian buku.
            </p>

            <div class="button-row">
                <a href="{{ route('login.admin') }}" class="button button-primary">Masuk sebagai Admin</a>
                <a href="{{ route('login.siswa') }}" class="button button-secondary">Masuk sebagai Siswa</a>
                <a href="{{ route('register') }}" class="button button-ghost">Daftar User</a>
            </div>

            <div class="stats-grid compact-grid">
                <article class="stat-card">
                    <span>Total Buku</span>
                    <strong>{{ $stats['books'] }}</strong>
                </article>
                <article class="stat-card">
                    <span>Total User</span>
                    <strong>{{ $stats['members'] }}</strong>
                </article>
                <article class="stat-card">
                    <span>Total Transaksi</span>
                    <strong>{{ $stats['borrowings'] }}</strong>
                </article>
            </div>
        </div>
    </section>

    <section class="content-grid three-cols">
        <article class="panel" data-reveal>
            <p class="eyebrow">Fitur Admin</p>
            <h2>Kelola seluruh data</h2>
            <ul class="feature-list">
                <li>Login admin dengan validasi username dan password.</li>
                <li>CRUD data buku lengkap dengan stok dan kategori.</li>
                <li>CRUD user siswa dan pengaturan status aktif.</li>
                <li>CRUD transaksi peminjaman dan pengembalian.</li>
                <li>Pencarian data untuk kondisi tertentu.</li>
            </ul>
        </article>

        <article class="panel" data-reveal>
            <p class="eyebrow">Fitur Siswa</p>
            <h2>Peminjaman lebih sederhana</h2>
            <ul class="feature-list">
                <li>Daftar user dan login sebagai siswa.</li>
                <li>Mencari buku berdasarkan judul, kategori, atau penulis.</li>
                <li>Melakukan peminjaman buku langsung dari dashboard.</li>
                <li>Melakukan pengembalian buku dengan catatan singkat.</li>
                <li>Melihat riwayat transaksi sendiri.</li>
            </ul>
        </article>

        <article class="panel" data-reveal>
            <p class="eyebrow">Struktur Alur</p>
            <h2>Mengikuti gambar tugas</h2>
            <ul class="feature-list">
                <li>Start → Login → pilih jalur admin atau siswa.</li>
                <li>Admin menuju dashboard dan memilih menu kelola data.</li>
                <li>Siswa dapat daftar user sebelum login.</li>
                <li>Setelah login siswa bisa memilih peminjaman atau pengembalian.</li>
                <li>Setiap proses berakhir di transaksi yang tercatat.</li>
            </ul>
        </article>
    </section>

    <section class="content-grid two-cols">
        <article class="panel" data-reveal>
            <p class="eyebrow">Alur Admin</p>
            <h2>Dashboard dan menu kerja</h2>
            <div class="flow-list">
                <div>1. Login sebagai admin.</div>
                <div>2. Validasi akun.</div>
                <div>3. Masuk ke dashboard admin.</div>
                <div>4. Pilih menu data buku, transaksi, atau user.</div>
                <div>5. Lakukan CRUD sesuai kebutuhan.</div>
            </div>
        </article>

        <article class="panel" data-reveal>
            <p class="eyebrow">Alur Siswa</p>
            <h2>Registrasi, pinjam, dan kembali</h2>
            <div class="flow-list">
                <div>1. Daftar user bila belum punya akun.</div>
                <div>2. Login sebagai siswa.</div>
                <div>3. Masuk ke dashboard siswa.</div>
                <div>4. Pilih buku dan lakukan peminjaman.</div>
                <div>5. Kembalikan buku dari daftar pinjaman aktif.</div>
            </div>
        </article>
    </section>

    <section class="panel" data-reveal>
        <div class="section-head">
            <div>
                <p class="eyebrow">Koleksi Awal</p>
                <h2>Contoh buku yang sudah tersedia</h2>
            </div>
        </div>

        <div class="book-grid">
            @forelse ($featuredBooks as $book)
                <article class="book-card">
                    <span class="book-badge">{{ $book->category ?: 'Umum' }}</span>
                    <h3>{{ $book->title }}</h3>
                    <p class="muted">{{ $book->author }}</p>
                    <dl class="mini-meta">
                        <div>
                            <dt>Rak</dt>
                            <dd>{{ $book->shelf_code ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt>Stok</dt>
                            <dd>{{ $book->available_stock }} / {{ $book->stock }}</dd>
                        </div>
                    </dl>
                </article>
            @empty
                <p class="muted">Belum ada data buku.</p>
            @endforelse
        </div>
    </section>
@endsection
