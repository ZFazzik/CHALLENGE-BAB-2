@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')

<div class="row align-items-center mb-5">

    <div class="col-md-4 text-center">
        <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow"
             style="width: 180px; height: 180px; font-size: 70px;">
            👨‍💻
        </div>
    </div>

    <div class="col-md-8">

        <h1 class="fw-bold mb-3">
            Tentang Saya
        </h1>

        <p class="lead">
            Halo, saya <strong>Faiz Azzikri</strong>.
        </p>

        <p>
            Saya merupakan mahasiswa yang memiliki minat besar
            pada bidang pengembangan perangkat lunak,
            web development, mobile development,
            serta pembuatan game menggunakan Roblox Studio.
        </p>

        <p>
            Saat ini saya aktif mempelajari Laravel,
            Flutter, Firebase, dan berbagai teknologi modern
            untuk membangun aplikasi yang bermanfaat dan
            memiliki tampilan yang menarik.
        </p>

    </div>

</div>

<hr class="my-5">

<h2 class="fw-bold mb-4">
    🚀 Keahlian
</h2>

<div class="card border-0 shadow-sm p-4">

    <div class="mb-4">

        <div class="d-flex justify-content-between">
            <span>Laravel</span>
            <strong>85%</strong>
        </div>

        <div class="progress">
            <div class="progress-bar bg-danger"
                 style="width: 85%">
            </div>
        </div>

    </div>

    <div class="mb-4">

        <div class="d-flex justify-content-between">
            <span>Flutter</span>
            <strong>80%</strong>
        </div>

        <div class="progress">
            <div class="progress-bar bg-primary"
                 style="width: 80%">
            </div>
        </div>

    </div>

    <div class="mb-4">

        <div class="d-flex justify-content-between">
            <span>Firebase</span>
            <strong>75%</strong>
        </div>

        <div class="progress">
            <div class="progress-bar bg-warning"
                 style="width: 75%">
            </div>
        </div>

    </div>

    <div class="mb-4">

        <div class="d-flex justify-content-between">
            <span>Roblox Studio</span>
            <strong>90%</strong>
        </div>

        <div class="progress">
            <div class="progress-bar bg-success"
                 style="width: 90%">
            </div>
        </div>

    </div>

    <div>

        <div class="d-flex justify-content-between">
            <span>UI / UX Design</span>
            <strong>70%</strong>
        </div>

        <div class="progress">
            <div class="progress-bar bg-info"
                 style="width: 70%">
            </div>
        </div>

    </div>

</div>

@endsection
