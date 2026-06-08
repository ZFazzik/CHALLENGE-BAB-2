@extends('layouts.app')

@section('title', 'Blog')

@section('content')

<div class="mb-5">
    <h1 class="fw-bold">Blog & Pengalaman Belajar</h1>

    <p class="text-muted">
        Catatan perjalanan saya dalam mempelajari Web Development,
        Mobile Development, dan Game Development.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <span class="badge bg-danger mb-3">
                    Laravel
                </span>

                <h4 class="fw-bold">
                    Belajar Laravel 13 dari Nol
                </h4>

                <p class="text-muted">
                    Pengalaman pertama saya mempelajari framework Laravel
                    mulai dari routing hingga Blade Template.
                </p>

                <small class="text-secondary">
                    5 Juni 2026
                </small>

            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <span class="badge bg-primary mb-3">
                    Flutter
                </span>

                <h4 class="fw-bold">
                    Integrasi Firebase pada Flutter
                </h4>

                <p class="text-muted">
                    Mempelajari autentikasi, database realtime,
                    dan penyimpanan data menggunakan Firebase.
                </p>

                <small class="text-secondary">
                    1 Juni 2026
                </small>

            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <span class="badge bg-success mb-3">
                    Roblox Studio
                </span>

                <h4 class="fw-bold">
                    Membangun Tropic Nusantara
                </h4>

                <p class="text-muted">
                    Proses pembuatan game sosial Roblox dengan konsep
                    komunitas dan interaksi pemain Indonesia.
                </p>

                <small class="text-secondary">
                    28 Mei 2026
                </small>

            </div>

        </div>
    </div>

</div>

@endsection
