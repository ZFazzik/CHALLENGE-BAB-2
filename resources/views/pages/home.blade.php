@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    {{-- Blade Components --}}
    <x-alert type="success" message="Selamat datang di Laravel 13!" />

    <x-alert type="warning" message="Ini adalah latihan Blade Component." />

    <x-alert type="danger" message="Contoh alert error Bootstrap." />

    {{-- Hero Section --}}
    <div class="hero-section p-5 mb-5 text-white rounded-4 shadow-lg">

    <div class="container-fluid py-4">

        <span class="badge bg-danger mb-3">
            👨‍💻 Personal Website
        </span>

        <h1 class="display-4 fw-bold text-danger">
            Halo, Saya Faiz Azzikri 👋
        </h1>

        <p class="fs-5 mt-3 col-md-8">
            Mahasiswa yang sedang mempelajari Web Development,
            Laravel, Flutter, dan berbagai teknologi modern lainnya.
            Website ini dibuat sebagai portofolio dan dokumentasi perjalanan belajar saya.
        </p>

        <a href="{{ route('kontak') }}"
           class="btn btn-danger btn-lg mt-3">
            Hubungi Saya →
        </a>

    </div>

</div>

    {{-- Fitur Cards --}}
<div class="row g-4">

@foreach($fitur as $item)

<div class="col-md-4">

    <div class="card h-100 border-0 shadow-sm">

        <div class="card-body text-center">

            <div style="font-size:3rem">
                {{ $item['icon'] }}
            </div>

            <h5 class="fw-bold mt-3">
                {{ $item['judul'] }}
            </h5>

            <p class="text-muted">
                {{ $item['desc'] }}
            </p>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection

@push('styles')
<style>

.hero-section{
    background: linear-gradient(
        135deg,
        #1f2937,
        #111827
    );
}

.card:hover{
    transform: translateY(-5px);
    transition: transform .3s ease;
}

</style>
@endpush
