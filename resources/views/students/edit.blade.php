@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
<div class="container mt-4">
    <h4>Edit Siswa</h4>
    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>NIS</label>
            <input type="text" name="nis" class="form-control" value="{{ $student->nis }}" required>
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
        </div>
        <div class="mb-3">
            <label>Kelas</label>
            <input type="text" name="class" class="form-control" value="{{ $student->class }}" required>
        </div>
        <div class="mb-3">
            <label>Jurusan</label>
            <input type="text" name="major" class="form-control" value="{{ $student->major }}" required>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
