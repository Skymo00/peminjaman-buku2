@extends('layouts.app')

@php($isAdmin = $role === 'admin')

@section('authPage', '1')
@section('bodyClass', 'auth-body')
@section('title', $isAdmin ? 'Login Admin' : 'Login Siswa')

@section('content')
    <section class="auth-login-wrap" data-reveal>
        <div class="auth-login-card">
            <div class="auth-login-head">
                <h1>Selamat Datang</h1>
                <p>Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            <div class="login-role-switch">
                <a href="{{ route('login.admin') }}" class="login-role-option {{ $isAdmin ? 'is-active' : '' }}">
                    <span class="login-role-icon">A</span>
                    <span>Admin</span>
                </a>
                <a href="{{ route('login.siswa') }}" class="login-role-option {{ $isAdmin ? '' : 'is-active' }}">
                    <span class="login-role-icon">S</span>
                    <span>Siswa</span>
                </a>
            </div>

            <form action="{{ $isAdmin ? route('login.admin.authenticate') : route('login.siswa.authenticate') }}" method="POST" class="auth-login-form">
                @csrf

                <label class="auth-login-group">
                    <span>Username</span>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                </label>

                <label class="auth-login-group">
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </label>

                <label class="auth-login-remember">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="auth-submit-button">Masuk Sekarang -></button>
            </form>

            <div class="auth-login-footer">
                @if ($isAdmin)
                    <p>Masuk sebagai siswa? <a href="{{ route('login.siswa') }}">Pilih akun Siswa</a></p>
                @else
                    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Siswa</a></p>
                @endif

                <a href="{{ route('home') }}" class="auth-back-link">Kembali ke halaman utama</a>
            </div>
        </div>
    </section>
@endsection
