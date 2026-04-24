@extends('layouts.app')

@section('title', 'Tambah User')
@section('pageEyebrow', 'Admin / User')
@section('pageTitle', 'Tambah User')
@section('pageSubtitle', 'Gunakan form ini untuk mendaftarkan siswa baru dari sisi admin.')

@section('content')
    <section class="panel" data-reveal>
        @include('admin.members._form')
    </section>
@endsection
