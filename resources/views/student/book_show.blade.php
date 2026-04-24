@extends('layouts.app')

@section('title', $book->title)
@section('pageEyebrow', 'Siswa / Detail Buku')
@section('pageTitle', $book->title)
@section('pageSubtitle', 'Lihat detail lengkap buku sebelum Anda meminjam.')

@section('pageActions')
    <a href="{{ route('student.dashboard') }}" class="button button-secondary">Kembali ke Dashboard</a>
@endsection

@section('content')
    <section class="content-grid two-cols">
        <article class="panel" data-reveal>
            <div class="book-detail-cover">
                @if ($book->cover_image_url)
                    <img src="{{ $book->cover_image_url }}" alt="Cover {{ $book->title }}" class="book-detail-image">
                @else
                    <div class="book-cover-placeholder">
                        <span>{{ strtoupper(substr($book->title, 0, 1)) }}</span>
                        <small>Tanpa Cover</small>
                    </div>
                @endif
            </div>
        </article>

        <article class="panel" data-reveal>
            <span class="book-badge">{{ $book->category ?: 'Umum' }}</span>
            <h2 style="margin-top: 0.85rem;">{{ $book->title }}</h2>
            <p class="muted" style="margin-top: 0.35rem;">{{ $book->author }}</p>

            <dl class="mini-meta" style="margin-top: 1.25rem;">
                <div>
                    <dt>Penerbit</dt>
                    <dd>{{ $book->publisher ?: '-' }}</dd>
                </div>
                <div>
                    <dt>Tahun Terbit</dt>
                    <dd>{{ $book->publish_year ?: '-' }}</dd>
                </div>
                <div>
                    <dt>Kode Rak</dt>
                    <dd>{{ $book->shelf_code ?: '-' }}</dd>
                </div>
                <div>
                    <dt>Stok Tersedia</dt>
                    <dd>{{ $book->available_stock }} dari {{ $book->stock }}</dd>
                </div>
            </dl>

            <div style="margin-top: 1.25rem;">
                <p class="eyebrow">Deskripsi Buku</p>
                <p>{{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}</p>
            </div>

            <form action="{{ route('student.borrowings.store') }}" method="POST" class="form-grid" style="margin-top: 1.25rem;">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <label class="form-group">
                    <span>Tanggal Pengembalian</span>
                    <input type="date" name="due_date" min="{{ now()->toDateString() }}" value="{{ old('due_date', $defaultDueDate) }}">
                </label>
                <label class="form-group">
                    <span>Catatan Pinjam</span>
                    <textarea name="notes" rows="3" placeholder="Catatan pinjam (opsional)">{{ old('notes') }}</textarea>
                </label>
                <div class="button-row">
                    <button type="submit" class="button button-primary" {{ $book->available_stock < 1 ? 'disabled' : '' }}>
                        {{ $book->available_stock < 1 ? 'Stok Habis' : 'Pinjam Buku Ini' }}
                    </button>
                </div>
            </form>
        </article>
    </section>
@endsection
