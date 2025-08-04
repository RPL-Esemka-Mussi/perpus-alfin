@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap');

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
        font-size: 2rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 2rem 2.5rem;
        box-shadow:
            10px 10px 30px rgba(0, 0, 0, 0.1),
            -10px -10px 30px rgba(255, 255, 255, 0.4);
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
    }

    .btn-primary {
        background: linear-gradient(to right, #0d6efd, #0dcaf0);
        border: none;
        color: white;
        font-weight: bold;
        padding: 10px 18px;
        border-radius: 12px;
        transition: 0.3s ease;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
    }

    .btn-primary:hover {
        background: #0b5ed7;
        transform: scale(1.05);
    }

    .btn-warning, .btn-danger {
        color: white;
        font-weight: bold;
        padding: 6px 12px;
        border-radius: 10px;
        border: none;
        transition: 0.3s ease;
    }

    .btn-warning {
        background-color: #ffc107;
    }

    .btn-warning:hover {
        background-color: #ffca2c;
        transform: scale(1.05);
    }

    .btn-danger {
        background-color: #dc3545;
    }

    .btn-danger:hover {
        background-color: #c82333;
        transform: scale(1.05);
    }

    .table {
        background-color: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    thead {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        font-weight: bold;
    }

    tbody tr {
        transition: 0.2s ease;
    }

    tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.025);
    }

    .badge {
        background: linear-gradient(135deg, #0dcaf0, #0d6efd);
        color: white;
        border-radius: 20px;
        padding: 6px 14px;
        font-size: 0.85rem;
    }
</style>

<div class="container py-5">
    <div class="glass-card">
        <h1 class="orbitron-title">
            <i class="fas fa-users"></i> Manajemen User
        </h1>

        <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah User
        </a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge">{{ ucfirst($user->role) }}</span></td>
                        <td>
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline-block;">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin?')" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
