@extends('layouts.app')

@section('title', 'Profil Siswa')
@section('pageEyebrow', 'Siswa')
@section('pageTitle', 'Profil Siswa')
@section('pageSubtitle', 'Kelola foto profil dan lihat ringkasan identitas akun Anda.')

@section('content')
    <section class="content-grid two-cols">
        <article class="panel" data-reveal>
            <div class="profile-hero">
                @if ($student->profile_photo_url)
                    <img src="{{ $student->profile_photo_url }}" alt="Foto profil {{ $student->name }}" class="profile-avatar profile-avatar-xl">
                @else
                    <span class="profile-avatar profile-avatar-xl profile-avatar-fallback">{{ $student->profile_initials }}</span>
                @endif
                <div>
                    <p class="eyebrow">Profil Siswa</p>
                    <h2>{{ $student->name }}</h2>
                    <p class="muted">{{ $student->class_name ?: '-' }} - {{ $student->student_number ?: $student->username }}</p>
                    <p class="muted">{{ $student->email ?: 'Email belum diisi' }}</p>
                    <p class="muted">{{ $student->phone ?: 'No. HP belum diisi' }}</p>
                </div>
            </div>

            <dl class="mini-meta" style="margin-top: 1.25rem;">
                <div>
                    <dt>//</dt>
                    <dd>{{ $student->username }}</dd>
                </div>
                <div>
                    <dt>//</dt>
                    <dd>{{ $student->class_name ?: '-' }}</dd>
                </div>
                <div>
                    <dt>NIS</dt>
                    <dd>{{ $student->student_number ?: '-' }}</dd>
                </div>
                <div>
                    <dt>Alamat</dt>
                    <dd>{{ $student->address ?: '-' }}</dd>
                </div>
            </dl>
        </article>

        <article class="panel" data-reveal>
            <div class="section-head">
                <div>
                    <p class="eyebrow">Foto Profil</p>
                    <h2>Perbarui foto Anda</h2>
                </div>
            </div>

            <form action="{{ route('student.profile-photo.update') }}" method="POST" enctype="multipart/form-data" class="form-grid">
                @csrf
                @method('PATCH')
                <label class="form-group">
                    <span>Pilih Foto</span>
                    <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                </label>
                <p class="helper-text">Gunakan foto wajah yang jelas. Format JPG atau PNG, maksimal 2 MB.</p>
                <div class="button-row">
                    <button type="submit" class="button button-primary">Simpan Foto Profil</button>
                    <a href="{{ route('student.dashboard') }}" class="button button-ghost">Kembali ke Dashboard</a>
                </div>
            </form>
        </article>
    </section>
@endsection
