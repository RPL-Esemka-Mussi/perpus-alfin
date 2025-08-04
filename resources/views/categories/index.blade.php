@extends('layouts.app')
@section('title', 'Data Kategori')

@section('content')
<!-- Orbitron & Font Awesome -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(145deg, #dbeafe, #f0f9ff);
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    .orbitron-title {
        font-family: 'Orbitron', sans-serif;
        font-weight: 600;
        color: #0d6efd;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        margin-bottom: 25px;
        font-size: 1.75rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-4px);
    }

    .btn-glass {
        padding: 8px 14px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 10px;
        transition: 0.3s ease;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(to right, #0d6efd, #0dcaf0);
        color: white;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
    }

    .btn-warning {
        background-color: #ffc107;
        color: white;
    }

    .btn-danger {
        background-color: #dc3545;
        color: white;
    }

    .btn-glass:hover {
        transform: scale(1.05);
        opacity: 0.95;
    }

    .table {
        background-color: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .table thead {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }

    .table tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
        transition: 0.2s ease;
    }
</style>

<div class="container py-4">
    <div class="glass-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="orbitron-title"><i class="fas fa-folder-open"></i> Data Kategori</h4>
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-glass">
                <i class="fas fa-plus me-1"></i> Tambah Kategori
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Kategori</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-glass" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin membuang kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-glass" title="Sampah">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data kategori</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
