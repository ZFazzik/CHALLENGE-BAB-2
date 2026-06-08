<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Mahasiswa</title>

    <style>
        body{
            font-family: Arial;
            max-width: 800px;
            margin:40px auto;
        }

        .card{
            border:1px solid #ddd;
            padding:20px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .success{
            color:green;
            font-weight:bold;
        }
    </style>

</head>
<body>

<h1>Dashboard Mahasiswa</h1>

<div class="card">

    <h2>Data Mahasiswa</h2>

    <p>Nama : {{ $nama }}</p>

    <p>Semester : {{ $semester }}</p>

    <p>IPK : {{ $ipk }}</p>

</div>

<div class="card">

    <h2>Status Akademik</h2>

    @if($ipk >= 3.5)

        <p class="success">Predikat Cumlaude</p>

    @else

        <p>Belajar lebih giat lagi</p>

    @endif

</div>

<div class="card">

    <h2>Status Mahasiswa</h2>

    @switch($status)

        @case('aktif')
            <p>Mahasiswa Aktif</p>
            @break

        @case('cuti')
            <p>Mahasiswa Cuti</p>
            @break

        @default
            <p>Status tidak diketahui</p>

    @endswitch

</div>

<div class="card">

    <h2>Mata Kuliah</h2>

    <ul>

        @foreach($matkuls as $matkul)

            <li>{{ $matkul }}</li>

        @endforeach

    </ul>

</div>

</body>
</html>
