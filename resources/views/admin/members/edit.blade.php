@extends('layouts.app')

@section('title', 'Edit User')
@section('pageEyebrow', 'Admin / User')
@section('pageTitle', 'Edit User')
@section('pageSubtitle', 'Perbarui identitas dan akses login user perpustakaan.')

@section('content')
    <section class="panel" data-reveal>
        @include('admin.members._form')
    </section>
@endsection
