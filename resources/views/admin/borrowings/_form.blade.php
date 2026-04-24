<form action="{{ $borrowing->exists ? route('admin.borrowings.update', $borrowing) : route('admin.borrowings.store') }}" method="POST" class="form-grid">
    @csrf
    @if ($borrowing->exists)
        @method('PUT')
    @endif

    <div class="split-grid">
        <label class="form-group">
            <span>User</span>
            <select name="user_id" required>
                <option value="">Pilih user</option>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}" @selected(old('user_id', $borrowing->user_id) == $member->id)>
                        {{ $member->name }} · {{ $member->username }} · {{ $member->class_name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="form-group">
            <span>Buku</span>
            <select name="book_id" required>
                <option value="">Pilih buku</option>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}" @selected(old('book_id', $borrowing->book_id) == $book->id)>
                        {{ $book->title }} · Sisa {{ $book->available_stock }} dari {{ $book->stock }}
                    </option>
                @endforeach
            </select>
        </label>
    </div>

    <div class="split-grid">
        <label class="form-group">
            <span>Tanggal Pinjam</span>
            <input type="date" name="borrowed_at" value="{{ old('borrowed_at', optional($borrowing->borrowed_at)->format('Y-m-d') ?? $borrowing->borrowed_at) }}" required>
        </label>

        <label class="form-group">
            <span>Jatuh Tempo</span>
            <input type="date" name="due_date" value="{{ old('due_date', optional($borrowing->due_date)->format('Y-m-d') ?? $borrowing->due_date) }}" required>
        </label>
    </div>

    <label class="form-group">
        <span>Catatan Peminjaman</span>
        <textarea name="notes" rows="3">{{ old('notes', $borrowing->notes) }}</textarea>
    </label>

    @if ($borrowing->exists)
        <div class="split-grid">
            <label class="form-group">
                <span>Status</span>
                <select name="status" required>
                    <option value="dipinjam" @selected(old('status', $borrowing->status) === 'dipinjam')>Dipinjam</option>
                    <option value="dikembalikan" @selected(old('status', $borrowing->status) === 'dikembalikan')>Dikembalikan</option>
                </select>
            </label>

            <label class="form-group">
                <span>Tanggal Kembali</span>
                <input type="date" name="returned_at" value="{{ old('returned_at', optional($borrowing->returned_at)->format('Y-m-d')) }}">
            </label>
        </div>

        <label class="form-group">
            <span>Catatan Pengembalian</span>
            <textarea name="return_notes" rows="3">{{ old('return_notes', $borrowing->return_notes) }}</textarea>
        </label>
    @endif

    <div class="button-row">
        <button type="submit" class="button button-primary">{{ $borrowing->exists ? 'Simpan Perubahan' : 'Simpan Transaksi' }}</button>
        <a href="{{ route('admin.borrowings.index') }}" class="button button-ghost">Kembali</a>
    </div>
</form>
