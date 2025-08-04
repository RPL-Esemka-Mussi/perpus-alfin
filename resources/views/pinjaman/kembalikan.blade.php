@extends('layouts.app')

@section('title', 'Pengembalian Buku')

@section('content')
<div class="card">
    <div class="card-header">Pengembalian Buku</div>
    <div class="card-body">
        <p><strong>Siswa:</strong> {{ $pinjaman->siswa->name }}</p>
        <p><strong>Buku:</strong> {{ $pinjaman->buku->title }}</p>
        <p><strong>Tanggal Pinjam:</strong> {{ $pinjaman->tanggal_pinjam }}</p>

        <form action="{{ route('pinjaman.kembali.store', $pinjaman->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success">Kembalikan Sekarang</button>
        </form>
    </div>
</div>
@endsection
