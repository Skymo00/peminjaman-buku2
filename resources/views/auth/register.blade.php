@extends('layouts.app')

@section('title', 'Daftar User')
@section('pageEyebrow', 'Pendaftaran')
@section('pageTitle', 'Daftar Sebagai User')
@section('pageSubtitle', 'Isi data siswa untuk mendapatkan akun peminjaman buku.')

@section('content')
    <section class="content-grid auth-grid">
        <article class="panel" data-reveal>
            <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
                @csrf

                <div class="split-grid">
                    <label class="form-group">
                        <span>Nama Lengkap</span>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </label>

                    <label class="form-group">
                        <span>Username</span>
                        <input type="text" name="username" value="{{ old('username') }}" required>
                    </label>
                </div>

                <div class="split-grid">
                    <label class="form-group">
                        <span>Email</span>
                        <input type="email" name="email" value="{{ old('email') }}">
                    </label>

                    <label class="form-group">
                        <span>NIS / Nomor User</span>
                        <input type="text" name="student_number" value="{{ old('student_number') }}">
                    </label>
                </div>

                <div class="split-grid">
                    <label class="form-group">
                        <span>Kelas</span>
                        <input type="text" name="class_name" value="{{ old('class_name') }}" placeholder="Contoh: XI RPL 1" required>
                    </label>

                    <label class="form-group">
                        <span>No. HP</span>
                        <input type="text" name="phone" value="{{ old('phone') }}">
                    </label>
                </div>

                <label class="form-group">
                    <span>Alamat</span>
                    <textarea name="address" rows="3">{{ old('address') }}</textarea>
                </label>

                <label class="form-group">
                    <span>Foto Profil</span>
                    <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    <small class="helper-text">Opsional. Format JPG atau PNG, maksimal 2 MB.</small>
                </label>

                <div class="split-grid">
                    <label class="form-group">
                        <span>Password</span>
                        <input type="password" name="password" required>
                    </label>

                    <label class="form-group">
                        <span>Konfirmasi Password</span>
                        <input type="password" name="password_confirmation" required>
                    </label>
                </div>

                <div class="button-row">
                    <button type="submit" class="button button-primary">Daftarkan Akun</button>
                    <a href="{{ route('login.siswa') }}" class="button button-secondary">Sudah Punya Akun</a>
                </div>
            </form>
        </article>

        <aside class="panel panel-accent" data-reveal>
            <p class="eyebrow">Keterangan</p>
            <h2>Alur siswa sesuai tugas</h2>
            <ul class="feature-list">
                <li>Siswa yang belum menjadi user harus mendaftar dahulu.</li>
                <li>Setelah pendaftaran berhasil, sistem langsung mengaktifkan akun.</li>
                <li>Login siswa digunakan untuk peminjaman dan pengembalian buku.</li>
                <li>Riwayat transaksi akan tersimpan di dashboard siswa.</li>
            </ul>
        </aside>
    </section>
@endsection
