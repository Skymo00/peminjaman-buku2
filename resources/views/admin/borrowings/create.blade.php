@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('pageEyebrow', 'Admin / Transaksi')
@section('pageTitle', 'Tambah Transaksi')
@section('pageSubtitle', 'Buat transaksi peminjaman baru untuk user perpustakaan.')

@section('content')
    <section class="panel" data-reveal>
        @include('admin.borrowings._form')
    </section>
@endsection
