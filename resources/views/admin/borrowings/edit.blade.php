@extends('layouts.app')

@section('title', 'Edit Transaksi')
@section('pageEyebrow', 'Admin / Transaksi')
@section('pageTitle', 'Edit Transaksi')
@section('pageSubtitle', 'Perbarui status peminjaman atau catatan pengembalian buku.')

@section('content')
    <section class="panel" data-reveal>
        @include('admin.borrowings._form')
    </section>
@endsection
