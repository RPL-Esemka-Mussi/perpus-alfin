@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins:wght@400;600&display=swap');

    body {
        background: linear-gradient(135deg, #e0f7fa, #f0f9ff);
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 2rem;
        box-shadow:
            0 10px 30px rgba(0, 0, 0, 0.1),
            0 -10px 30px rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-4px);
    }

    h4 {
        font-family: 'Orbitron', sans-serif;
        font-weight: 600;
        color: #0d6efd;
        margin-bottom: 20px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    .btn-primary {
        background: linear-gradient(to right, #0d6efd, #0dcaf0);
        border: none;
        font-weight: bold;
        border-radius: 10px;
        transition: 0.3s ease;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
    }

    .btn-primary:hover {
        background: #0b5ed7;
        transform: scale(1.05);
    }

    .btn-warning, .btn-danger {
        font-weight: bold;
        border: none;
        border-radius: 10px;
        padding: 6px 12px;
    }

    .btn-warning:hover {
        background-color: #ffca2c;
        transform: scale(1.05);
    }

    .btn-danger:hover {
        background-color: #c82333;
        transform: scale(1.05);
    }

    .table {
        background-color: transparent;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
    }

    thead {
        background-color: rgba(13, 110, 253, 0.08);
        color: #0d6efd;
        font-weight: bold;
    }

    tbody tr {
        transition: 0.2s ease;
    }

    tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.03);
    }
</style>

<div class="container py-5">
    <div class="glass-card">
        <h4><i class="fas fa-user-graduate"></i> Data Siswa</h4>

        <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Siswa
        </a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->nis }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->class }}</td>
                        <td>{{ $student->major }}</td>
                        <td>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">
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
