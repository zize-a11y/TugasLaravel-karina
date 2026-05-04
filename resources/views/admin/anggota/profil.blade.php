<!DOCTYPE html>
<html>

<head>
    <title>Profil Anggota</title>

    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition">

    <div class="container mt-5">

        <div class="card">
            <div class="card-header bg-info text-white">
                <h4>Profil Anggota</h4>
            </div>

            <div class="card-body">

                <p><b>Nama:</b> {{ $anggota->nama }}</p>
                <p><b>NIM:</b> {{ $anggota->nim }}</p>
                <p><b>Jurusan:</b> {{ $anggota->jurusan }}</p>
                <p><b>Email:</b> {{ $anggota->email }}</p>

                <a href="/" class="btn btn-secondary">Kembali</a>
                <a href="/logout" class="btn btn-danger">Logout</a>

            </div>
        </div>

    </div>

</body>

</html>
