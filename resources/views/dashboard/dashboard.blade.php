@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(-45deg, #1e1e2f, #0f2027, #203a43, #2c5364);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    @keyframes gradientBG {
        0% {background-position: 0% 50%;}
        50% {background-position: 100% 50%;}
        100% {background-position: 0% 50%;}
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.07);
        border-radius: 20px;
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.15);
        padding: 2rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
    }

    .glass-icon {
        position: absolute;
        top: -10px;
        right: -10px;
        font-size: 6rem;
        color: rgba(255, 255, 255, 0.07);
    }

    .glass-title {
        font-size: 1rem;
        text-transform: uppercase;
        color: #aaa;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .glass-value {
        font-size: 2.7rem;
        font-weight: 800;
        color: #ffffff;
        margin-top: 0.2rem;
    }

    .title-hero {
        font-family: 'Orbitron', sans-serif;
        font-size: 2.7rem;
        font-weight: 800;
        color: #00f5ff;
        animation: fadeInDown 1s ease;
        text-shadow: 0 0 8px rgba(0, 245, 255, 0.4);
    }

    @keyframes fadeInDown {
        from {
            transform: translateY(-30px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .text-muted {
        color: #cccccc !important;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="title-hero">📚 Sistem Informasi Perpustakaan</h1>
        <p class="text-muted">Manajemen perpustakaan kini jadi lebih mudah, cepat, dan elegan.</p>
    </div>

    <div class="row g-4 justify-content-center">
        @php
            $cards = [
                ['title' => 'Total Buku', 'value' => $totalBooks ?? 0, 'icon' => 'fa-book'],
                ['title' => 'Total Siswa', 'value' => $totalStudents ?? 0, 'icon' => 'fa-user-graduate'],
                ['title' => 'Peminjaman Hari Ini', 'value' => $todayLoans ?? 0, 'icon' => 'fa-calendar-day'],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="col-sm-6 col-md-4">
            <div class="glass-card">
                <i class="fas {{ $card['icon'] }} glass-icon"></i>
                <div class="glass-title">{{ $card['title'] }}</div>
                <div class="glass-value">{{ $card['value'] }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
