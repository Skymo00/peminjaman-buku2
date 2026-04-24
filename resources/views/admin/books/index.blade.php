@extends('layouts.app')

@section('title', 'Data Buku')
@section('pageEyebrow', 'Admin / Buku')
@section('pageTitle', 'Kelola Data Buku')
@section('pageSubtitle', 'CRUD data buku lengkap dengan pencarian dan stok tersedia.')

@section('pageActions')
    <a href="{{ route('admin.books.create') }}" class="button button-primary">Tambah Buku</a>
@endsection

@section('content')
    <section class="panel" data-reveal>
        <form method="GET" class="toolbar">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari judul, penulis, kategori, atau rak">
            <div class="button-row">
                <button type="submit" class="button button-secondary">Cari</button>
                <a href="{{ route('admin.books.index') }}" class="button button-ghost">Reset</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                        <th>Rak</th>
                        <th>Stok</th>
                        <th>Tersedia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td>
                                @if ($book->cover_image_url)
                                    <img src="{{ $book->cover_image_url }}" alt="Cover {{ $book->title }}" class="book-cover-thumb">
                                @else
                                    <span class="book-cover-thumb book-cover-fallback">{{ strtoupper(substr($book->title, 0, 1)) }}</span>
                                @endif
                            </td>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->category ?: '-' }}</td>
                            <td>{{ $book->shelf_code ?: '-' }}</td>
                            <td>{{ $book->stock }}</td>
                            <td>{{ $book->available_stock }}</td>
                            <td class="action-cell">
                                <a href="{{ route('admin.books.edit', $book) }}" class="button button-small button-secondary">Edit</a>
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button button-small button-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-cell">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $books->links() }}
    </section>
@endsection
