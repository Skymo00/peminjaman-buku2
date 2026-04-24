@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('pageEyebrow', 'Admin / Log Aktivitas')
@section('pageTitle', 'Log Aktivitas Sistem')
@section('pageSubtitle', 'Pantau login, transaksi peminjaman, pengembalian, dan perubahan penting lainnya.')

@section('content')
    <section class="stats-grid compact-grid" data-reveal>
        <article class="stat-card">
            <span>Total Log</span>
            <strong>{{ $stats['total'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Aktivitas Hari Ini</span>
            <strong>{{ $stats['today'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Login 7 Hari</span>
            <strong>{{ $stats['weeklyLogins'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Transaksi 7 Hari</span>
            <strong>{{ $stats['weeklyTransactions'] }}</strong>
        </article>
    </section>

    <section class="panel" data-reveal>
        <form method="GET" class="toolbar toolbar-wide">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari aktivitas, user, atau deskripsi">
            <select name="activity">
                <option value="">Semua aktivitas</option>
                @foreach ($activityOptions as $option)
                    <option value="{{ $option }}" @selected($activity === $option)>{{ $option }}</option>
                @endforeach
            </select>
            <div class="button-row">
                <button type="submit" class="button button-secondary">Cari</button>
                <a href="{{ route('admin.activity-logs.index') }}" class="button button-ghost">Reset</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aktivitas</th>
                        <th>User</th>
                        <th>Target</th>
                        <th>Deskripsi</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>
                                <strong>{{ $log->created_at->format('d/m/Y') }}</strong><br>
                                <span class="muted">{{ $log->created_at->format('H:i') }}</span>
                            </td>
                            <td><span class="badge {{ $log->activity === 'LOGIN' || $log->activity === 'LOGOUT' ? 'badge-success' : 'badge-warning' }}">{{ $log->activity }}</span></td>
                            <td>
                                <strong>{{ $log->user?->name ?? 'Sistem' }}</strong><br>
                                <span class="muted">{{ $log->user?->username ?? '-' }}</span>
                            </td>
                            <td>
                                {{ class_basename($log->model_type) ?: '-' }}
                                @if ($log->model_id)
                                    <br><span class="muted">ID: {{ $log->model_id }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $log->description ?: '-' }}
                                @if ($log->ip_address)
                                    <br><span class="muted">IP: {{ $log->ip_address }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($log->old_values || $log->new_values)
                                    <div class="log-detail-stack">
                                        @if ($log->old_values)
                                            <details>
                                                <summary>Data Lama</summary>
                                                <pre class="log-json">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                            </details>
                                        @endif

                                        @if ($log->new_values)
                                            <details>
                                                <summary>Data Baru</summary>
                                                <pre class="log-json">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                            </details>
                                        @endif
                                    </div>
                                @else
                                    <span class="muted">Tidak ada detail perubahan.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">Belum ada log aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $logs->links() }}
    </section>
@endsection
