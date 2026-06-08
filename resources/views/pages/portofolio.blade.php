@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')
<x-breadcrumb
    :items="[
        ['label'=>'Beranda','url'=>'/'],
        ['label'=>'Portofolio','url'=>'/portofolio']
    ]"
/>

<x-alert
    type="info"
    message="Berikut beberapa project yang pernah saya kerjakan."
/>

<div class="mb-4">
    <x-button
        href="{{ route('kontak') }}"
        variant="danger">

        Hubungi Saya

    </x-button>
</div>

<div class="mb-5">
    <h1 class="fw-bold">Portofolio Saya</h1>
    <p class="text-muted">
        Beberapa project yang pernah saya kerjakan selama belajar
        Web Development, Mobile Development, dan Game Development.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">

            <div class="card-body">

                <div class="fs-1 mb-3">🎮</div>

                <h4 class="fw-bold">
                    Tropic Nusantara
                </h4>

                <p class="text-muted">
                    Game sosial berbasis Roblox yang terinspirasi
                    dari konsep komunitas Indonesia.
                </p>

    <x-badge color="success">
        Roblox Studio
    </x-badge>

            </div>

        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">

            <div class="card-body">

                <div class="fs-1 mb-3">📱</div>

                <h4 class="fw-bold">
                    Aplikasi Flutter
                </h4>

                <p class="text-muted">
                    Aplikasi mobile menggunakan Flutter dan Firebase
                    untuk kebutuhan akademik.
                </p>

    <x-badge color="primary">
        Flutter
    </x-badge>

            </div>

        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">

            <div class="card-body">

                <div class="fs-1 mb-3">🌐</div>

                <h4 class="fw-bold">
                    Website Laravel
                </h4>

                <p class="text-muted">
                    Website portfolio dan latihan CRUD menggunakan
                    Laravel 13 dan Bootstrap.
                </p>

    <x-badge color="danger">
        Laravel
    </x-badge>

            </div>

        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">

            <div class="card-body">

                <div class="fs-1 mb-3">💻</div>

                <h4 class="fw-bold">
                    Sistem Informasi
                </h4>

                <p class="text-muted">
                    Project akademik berbasis web untuk pengelolaan
                    data dan laporan.
                </p>

    <x-badge color="dark">
        PHP & MySQL
    </x-badge>

            </div>

        </div>
    </div>

</div>

<hr class="my-5">

<h3 class="mb-3">
    Contoh Blade Component Card
</h3>

<x-card title="Portfolio Highlight">

    Website portofolio modern menggunakan Laravel 13 dan Bootstrap 5.

</x-card>

@endsection
