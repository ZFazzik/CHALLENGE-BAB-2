@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

<div class="mb-5">
    <h1 class="fw-bold">Hubungi Saya</h1>
    <p class="text-muted">
        Tertarik bekerja sama atau sekadar berdiskusi?
        Silakan hubungi saya melalui informasi di bawah ini.
    </p>
</div>

<div class="row g-4">

    {{-- Profil --}}
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body text-center">

                <div class="mb-3">
                    <div class="bg-dark text-white rounded-circle d-inline-flex
                        align-items-center justify-content-center"
                        style="width:120px;height:120px;font-size:3rem;">
                        👨‍💻
                    </div>
                </div>

                <h3 class="fw-bold">
                    Faiz Azzikri
                </h3>

                <p class="text-muted">
                    Web Developer • Mobile Developer • Roblox Creator
                </p>

                <hr>

                <div class="text-start">

                    <p>
                        📧 Faizzazzikri@gmail.com
                    </p>

                    <p>
                        📱 +62 895-0381-0740
                    </p>

                    <p>
                        📍 Indonesia
                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- Form Kontak --}}
    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <h4 class="fw-bold mb-4">
                    Kirim Pesan
                </h4>

                <form>

                    <div class="mb-3">
                        <label class="form-label">
                            Nama
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Masukkan nama">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            placeholder="Masukkan email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Pesan
                        </label>

                        <textarea
                            class="form-control"
                            rows="6"
                            placeholder="Tulis pesan Anda"></textarea>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-danger">

                        Kirim Pesan 🚀

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

{{-- Sosial Media --}}

<div class="card border-0 shadow-sm mt-5">

    <div class="card-body text-center">

        <h4 class="fw-bold mb-4">
            Temukan Saya di
        </h4>

        <div class="d-flex justify-content-center gap-3 flex-wrap">

            <a ZFazzik
               class="btn btn-dark">
                GitHub
            </a>

            <a FaizAzzikri
               class="btn btn-primary">
                Facebook
            </a>

            <a azzikriichfu
               class="btn btn-danger">
                Instagram
            </a>

            <a 089503810740
               class="btn btn-success">
                WhatsApp
            </a>

        </div>

    </div>

</div>

@endsection
