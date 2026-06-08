<?php

use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', function () {

    $fitur = [
        [
            'icon' => '🚀',
            'judul' => 'MVC Architecture',
            'desc' => 'Struktur kode yang rapi dan terorganisir'
        ],
        [
            'icon' => '🗄️',
            'judul' => 'Eloquent ORM',
            'desc' => 'Akses database dengan cara yang elegan'
        ],
        [
            'icon' => '🎨',
            'judul' => 'Blade Template',
            'desc' => 'Template engine yang powerful dan fleksibel'
        ],
        [
            'icon' => '🔐',
            'judul' => 'Security',
            'desc' => 'Fitur keamanan bawaan yang komprehensif'
        ],
        [
            'icon' => '⚡',
            'judul' => 'Artisan CLI',
            'desc' => 'Command line tool untuk produktivitas'
        ],
        [
            'icon' => '📦',
            'judul' => 'Package Ecosystem',
            'desc' => 'Ribuan paket siap pakai dari Composer'
        ],
    ];

    return view('pages.home', compact('fitur'));

})->name('home');


// Halaman Tentang
Route::get('/tentang', function () {

    $tim = [
        [
            'nama' => 'Dina Budhi Utami, M.T.',
            'peran' => 'Dosen Pengampu',
            'foto' => null
        ],
        [
            'nama' => 'Firayza',
            'peran' => 'Asisten Lab',
            'foto' => null
        ],
        [
            'nama' => 'Fahmy',
            'peran' => 'Asisten Lab',
            'foto' => null
        ],
    ];

    return view('pages.tentang', compact('tim'));

})->name('tentang');


// Halaman Kontak
Route::get('/kontak', function () {

    return view('pages.kontak');

})->name('kontak');

// Halaman Portofolio
Route::get('/portofolio', function () {

    $proyek = [
        [
            'judul' => 'Website Sekolah',
            'deskripsi' => 'Website informasi sekolah berbasis Laravel'
        ],
        [
            'judul' => 'Aplikasi Kasir',
            'deskripsi' => 'Sistem kasir sederhana menggunakan PHP'
        ],
        [
            'judul' => 'Sistem Perpustakaan',
            'deskripsi' => 'Manajemen buku dan peminjaman'
        ],
        [
            'judul' => 'Company Profile',
            'deskripsi' => 'Website profil perusahaan modern'
        ],
    ];

    return view('pages.portofolio', compact('proyek'));

})->name('portofolio');


// Halaman Blog
Route::get('/blog', function () {

    $artikel = [
        'Belajar Laravel dari Nol',
        'Mengenal Blade Template',
        'Routing pada Laravel',
        'Eloquent ORM untuk Pemula',
        'Membuat Layout dengan Bootstrap'
    ];

    return view('pages.blog', compact('artikel'));

})->name('blog');
