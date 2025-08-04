@extends('layouts.app')

@section('title', 'Data Peminjaman')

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

    .btn-warning {
        background-color: #ffcc00;
        border: none;
        color: #000;
    }

    .btn-warning:hover {
        background-color: #e6b800;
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-book-reader me-2"></i> Data Peminjaman Buku</h4>
            <a href="{{ route('pinjaman.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Peminjaman
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_pinjaman as $pinjam)
                        <tr>
                            <td>{{ $pinjam->siswa->name }}</td>
                            <td>{{ $pinjam->buku->title }}</td>
                            <td>{{ $pinjam->tanggal_pinjam }}</td>
                            <td>{{ $pinjam->tanggal_kembali ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $pinjam->status == 'dipinjam' ? 'warning' : 'success' }}">
                                    {{ ucfirst($pinjam->status) }}
                                </span>
                            </td>
                            <td>
                                @if ($pinjam->status == 'dipinjam')
                                    <a href="{{ route('pinjaman.kembali', $pinjam->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-undo-alt"></i> Kembalikan
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted">Belum ada data peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
