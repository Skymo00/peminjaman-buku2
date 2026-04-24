<form action="{{ $member->exists ? route('admin.members.update', $member) : route('admin.members.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
    @csrf
    @if ($member->exists)
        @method('PUT')
    @endif

    @if ($member->profile_photo_url)
        <div class="profile-photo-inline">
            <img src="{{ $member->profile_photo_url }}" alt="Foto profil {{ $member->name }}" class="profile-avatar profile-avatar-large">
            <div>
                <strong>Foto profil saat ini</strong>
                <p class="muted">Unggah foto baru untuk mengganti yang lama.</p>
            </div>
        </div>
    @endif

    <div class="split-grid">
        <label class="form-group">
            <span>Nama Lengkap</span>
            <input type="text" name="name" value="{{ old('name', $member->name) }}" required>
        </label>

        <label class="form-group">
            <span>Username</span>
            <input type="text" name="username" value="{{ old('username', $member->username) }}" required>
        </label>
    </div>

    <div class="split-grid">
        <label class="form-group">
            <span>Email</span>
            <input type="email" name="email" value="{{ old('email', $member->email) }}">
        </label>

        <label class="form-group">
            <span>NIS / Nomor User</span>
            <input type="text" name="student_number" value="{{ old('student_number', $member->student_number) }}">
        </label>
    </div>

    <div class="split-grid">
        <label class="form-group">
            <span>Kelas</span>
            <input type="text" name="class_name" value="{{ old('class_name', $member->class_name) }}" required>
        </label>

        <label class="form-group">
            <span>No. HP</span>
            <input type="text" name="phone" value="{{ old('phone', $member->phone) }}">
        </label>
    </div>

    <label class="form-group">
        <span>Alamat</span>
        <textarea name="address" rows="4">{{ old('address', $member->address) }}</textarea>
    </label>

    <label class="form-group">
        <span>Foto Profil</span>
        <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
        <small class="helper-text">Opsional. Format JPG atau PNG, maksimal 2 MB.</small>
    </label>

    <div class="split-grid">
        <label class="form-group">
            <span>Password {{ $member->exists ? '(opsional)' : '' }}</span>
            <input type="password" name="password" {{ $member->exists ? '' : 'required' }}>
        </label>

        <label class="form-group">
            <span>Konfirmasi Password</span>
            <input type="password" name="password_confirmation" {{ $member->exists ? '' : 'required' }}>
        </label>
    </div>

    <label class="checkbox-row">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $member->exists ? $member->is_active : true) ? 'checked' : '' }}>
        <span>User aktif dan dapat login</span>
    </label>

    <div class="button-row">
        <button type="submit" class="button button-primary">{{ $member->exists ? 'Simpan Perubahan' : 'Simpan User' }}</button>
        <a href="{{ route('admin.members.index') }}" class="button button-ghost">Kembali</a>
    </div>
</form>
