@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to bottom right, #eef2f3, #dfe9f3);
    }

    h4 {
        font-family: 'Orbitron', sans-serif;
        font-size: 1.6rem;
        color: #212529;
    }

    .card-glass {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(14px);
        border-radius: 20px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        padding: 30px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn {
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .btn i {
        margin-right: 4px;
    }

    .btn-primary {
        background-color: #0069d9;
        border: none;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        transform: scale(1.03);
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
        color: #fff;
    }

    .btn-danger:hover {
        background-color: #bd2130;
        transform: scale(1.03);
    }

    .table thead th {
        background-color: #007bff;
        color: #fff;
        text-align: center;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }

    .table-bordered td, .table-bordered th {
        border: 1px solid #dee2e6;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.08);
        transition: 0.2s;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.45em 0.8em;
        border-radius: 0.5rem;
        transition: 0.3s;
    }

    .badge.bg-warning {
        background-color: #ffe066 !important;
        color: #000;
    }

    .badge.bg-success {
        background-color: #6fdc6f !important;
        color: #fff;
    }

    .form-label {
        font-weight: 500;
        color: #333;
    }

    .form-control, .form-select {
        border-radius: 10px;
    }

    .alert {
        border-radius: 8px;
        font-weight: 500;
    }

    .text-muted {
        font-style: italic;
    }
</style>

<div class="container mt-5">
    <div class="card-glass">
        <h4><i class="fas fa-book-reader me-2"></i> Laporan Peminjaman & Pengembalian</h4>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="siswa_id" class="form-label">Pilih Siswa</label>
                <select name="siswa_id" id="siswa_id" class="form-select shadow-sm">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_awal" class="form-control shadow-sm" value="{{ request('tanggal_awal') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control shadow-sm" value="{{ request('tanggal_akhir') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 shadow-sm">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>

        <!-- Tombol Export -->
        <a href="{{ route('laporan.export', request()->query()) }}" class="btn btn-danger mb-3 shadow-sm">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa->name ?? '-' }}</td>
                            <td>{{ $item->buku->title ?? '-' }}</td>
                            <td>{{ $item->tanggal_pinjam }}</td>
                            <td>{{ $item->tanggal_kembali ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $item->status == 'dipinjam' ? 'warning' : 'success' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                @if($item->status == 'dikembalikan')
                                    Rp {{ number_format($item->denda ?? 0, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-muted">Tidak ada data ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
