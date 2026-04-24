<form action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
    @csrf
    @if ($book->exists)
        @method('PUT')
    @endif

    @if ($book->cover_image_url)
        <div class="profile-photo-inline">
            <img src="{{ $book->cover_image_url }}" alt="Cover {{ $book->title }}" class="book-cover-preview">
            <div>
                <strong>Cover buku saat ini</strong>
                <p class="muted">Unggah cover baru untuk mengganti gambar yang lama.</p>
            </div>
        </div>
    @endif

    <div class="split-grid">
        <label class="form-group">
            <span>Judul Buku</span>
            <input type="text" name="title" value="{{ old('title', $book->title) }}" required>
        </label>

        <label class="form-group">
            <span>Penulis</span>
            <input type="text" name="author" value="{{ old('author', $book->author) }}" required>
        </label>
    </div>

    <div class="split-grid">
        <label class="form-group">
            <span>Penerbit</span>
            <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}">
        </label>

        <label class="form-group">
            <span>Tahun Terbit</span>
            <input type="number" name="publish_year" value="{{ old('publish_year', $book->publish_year) }}">
        </label>
    </div>

    <div class="split-grid">
        <label class="form-group">
            <span>Kategori</span>
            <input type="text" name="category" value="{{ old('category', $book->category) }}">
        </label>

        <label class="form-group">
            <span>Kode Rak</span>
            <input type="text" name="shelf_code" value="{{ old('shelf_code', $book->shelf_code) }}">
        </label>
    </div>

    <label class="form-group">
        <span>Cover Buku</span>
        <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        <small class="helper-text">Opsional. Format JPG, PNG, atau WEBP, maksimal 2 MB.</small>
    </label>

    <label class="form-group">
        <span>Jumlah Stok</span>
        <input type="number" name="stock" min="1" value="{{ old('stock', $book->stock ?: 1) }}" required>
        @if ($book->exists)
            <small class="helper-text">Sedang dipinjam: {{ $book->active_borrowings_count ?? 0 }} buku.</small>
        @endif
    </label>

    <label class="form-group">
        <span>Deskripsi</span>
        <textarea name="description" rows="4">{{ old('description', $book->description) }}</textarea>
    </label>

    <div class="button-row">
        <button type="submit" class="button button-primary">{{ $book->exists ? 'Simpan Perubahan' : 'Simpan Buku' }}</button>
        <a href="{{ route('admin.books.index') }}" class="button button-ghost">Kembali</a>
    </div>
</form>
