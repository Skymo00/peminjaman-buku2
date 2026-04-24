@extends('layouts.app')

@section('title', 'Detail Denda')
@section('pageEyebrow', 'Admin / Denda')
@section('pageTitle', 'Detail Denda')

@section('pageActions')
    <a href="{{ route('admin.fines.index') }}" class="button button-secondary">Kembali</a>
@endsection

@section('content')
    <section class="panel" data-reveal>
        <div class="info-grid">
            <div class="info-group">
                <label>User</label>
                <p>{{ $fine->user->name }} ({{ $fine->user->username }})</p>
            </div>
            <div class="info-group">
                <label>Buku</label>
                <p>{{ $fine->borrowing->book->title }}</p>
            </div>
            <div class="info-group">
                <label>Tanggal Jatuh Tempo</label>
                <p>{{ $fine->borrowing->due_date->format('d/m/Y') }}</p>
            </div>
            <div class="info-group">
                <label>Status Buku</label>
                <p>{{ $fine->borrowing->status === 'dikembalikan' ? 'Sudah dikembalikan' : 'Masih dipinjam' }}</p>
            </div>
            <div class="info-group">
                <label>Tanggal Dikembalikan</label>
                <p>{{ $fine->borrowing->returned_at?->format('d/m/Y') ?: 'Belum dikembalikan' }}</p>
            </div>
            <div class="info-group">
                <label>Hari Terlambat</label>
                <p><strong>{{ $fine->days_late }} hari</strong></p>
            </div>
            <div class="info-group">
                <label>Denda per Hari</label>
                <p>Rp {{ number_format($fine->amount_per_day, 0, ',', '.') }}</p>
            </div>
            <div class="info-group">
                <label>Total Denda</label>
                <p><strong style="font-size: 1.3em; color: #e74c3c;">Rp {{ number_format($fine->total_amount, 0, ',', '.') }}</strong></p>
            </div>
            <div class="info-group">
                <label>Status</label>
                <p>
                    <span class="badge {{ $fine->is_paid ? 'badge-success' : 'badge-danger' }}">
                        {{ $fine->is_paid ? 'Lunas' : 'Belum Lunas' }}
                    </span>
                </p>
            </div>
            @if ($fine->is_paid)
                <div class="info-group">
                    <label>Tanggal Pembayaran</label>
                    <p>{{ $fine->paid_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="info-group">
                    <label>Metode Pembayaran</label>
                    <p>{{ ucfirst($fine->payment_method) }}</p>
                </div>
            @endif
            @if ($fine->notes)
                <div class="info-group">
                    <label>Catatan</label>
                    <p>{{ $fine->notes }}</p>
                </div>
            @endif
        </div>

        @if (!$fine->is_paid && $fine->borrowing->status === 'dikembalikan')
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e0e0e0;">
                <h3>Proses Pembayaran</h3>
                <form action="{{ route('admin.fines.mark-as-paid', $fine) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" required>
                            <option value="">Pilih metode</option>
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer</option>
                            <option value="check">Cek</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan (Opsional)</label>
                        <textarea name="notes" id="notes" placeholder="Catatan pembayaran..." rows="4"></textarea>
                    </div>

                    <button type="submit" class="button button-success" onclick="return confirm('Tandai denda ini sebagai lunas?')">
                        Tandai sebagai Lunas
                    </button>
                </form>
            </div>
        @elseif (!$fine->is_paid)
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e0e0e0;">
                <p class="muted">Denda sudah terlihat karena masa pinjam lewat jatuh tempo, tetapi pelunasan baru bisa dilakukan setelah buku dikembalikan.</p>
            </div>
        @endif
    </section>
@endsection

<style>
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .info-group {
        display: flex;
        flex-direction: column;
    }

    .info-group label {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #666;
    }

    .info-group p {
        margin: 0;
        color: #333;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-family: inherit;
        font-size: 1rem;
    }

    .form-group textarea {
        resize: vertical;
    }
</style>
