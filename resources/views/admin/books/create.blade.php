@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('pageEyebrow', 'Admin / Buku')
@section('pageTitle', 'Tambah Data Buku')
@section('pageSubtitle', 'Masukkan buku baru ke katalog perpustakaan sekolah.')

@section('content')
    <section class="panel" data-reveal>
        @include('admin.books._form')
    </section>
@endsection
