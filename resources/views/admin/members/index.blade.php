@extends('layouts.app')

@section('title', 'Kelola User')
@section('pageEyebrow', 'Admin / User')
@section('pageTitle', 'Kelola User')
@section('pageSubtitle', 'CRUD user siswa lengkap dengan status aktif dan pencarian cepat.')

@section('pageActions')
    <a href="{{ route('admin.members.create') }}" class="button button-primary">Tambah User</a>
@endsection

@section('content')
    <section class="panel" data-reveal>
        <form method="GET" class="toolbar">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama, username, NIS, atau kelas">
            <div class="button-row">
                <button type="submit" class="button button-secondary">Cari</button>
                <a href="{{ route('admin.members.index') }}" class="button button-ghost">Reset</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td>
                                <div class="profile-photo-inline">
                                    @if ($member->profile_photo_url)
                                        <img src="{{ $member->profile_photo_url }}" alt="Foto profil {{ $member->name }}" class="profile-avatar">
                                    @else
                                        <span class="profile-avatar profile-avatar-fallback">{{ $member->profile_initials }}</span>
                                    @endif
                                    <div>
                                        <strong>{{ $member->name }}</strong>
                                        <div class="muted">{{ $member->email ?: 'Tanpa email' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $member->username }}</td>
                            <td>{{ $member->student_number ?: '-' }}</td>
                            <td>{{ $member->class_name }}</td>
                            <td>{{ $member->phone ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $member->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="action-cell">
                                <a href="{{ route('admin.members.edit', $member) }}" class="button button-small button-secondary">Edit</a>
                                <form action="{{ route('admin.members.destroy', $member) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button button-small button-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">Belum ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $members->links() }}
    </section>
@endsection
