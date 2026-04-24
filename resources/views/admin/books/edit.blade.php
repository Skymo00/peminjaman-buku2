@extends('layouts.app')

@section('title', 'Edit Buku')
@section('pageEyebrow', 'Admin / Buku')
@section('pageTitle', 'Edit Data Buku')
@section('pageSubtitle', 'Perbarui data buku tanpa mengganggu transaksi yang sedang berjalan.')

@section('content')
    <section class="panel" data-reveal>
        @include('admin.books._form')
    </section>
@endsection
