<!DOCTYPE html>
<html>

<head>
    <title>Sistem Himpunan</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition">

    <div class="container mt-5">

        <div class="text-center">
            <h1>Sistem Informasi Himpunan</h1>
            <p>Aplikasi Pendaftaran & Aspirasi Mahasiswa</p>
        </div>

        <div class="row mt-4">

            <!-- Daftar Anggota -->
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user fa-3x mb-3"></i>
                        <h4>Daftar Anggota</h4>
                        <p>Isi data untuk menjadi anggota himpunan</p>
                        <a href="/daftar" class="btn btn-primary">Masuk</a>
                    </div>
                </div>
            </div>

            <!-- Aspirasi -->
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-comments fa-3x mb-3"></i>
                        <h4>Kirim Aspirasi</h4>
                        <p>Sampaikan aspirasi Anda</p>
                        <a href="/aspirasi" class="btn btn-success">Masuk</a>
                    </div>
                </div>
            </div>

            <!-- Admin -->
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-cogs fa-3x mb-3"></i>
                        <h4>Admin</h4>
                        <p>Kelola data anggota & aspirasi</p>
                        <a href="/admin" class="btn btn-danger">Masuk</a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- JS -->
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

</body>

</html>
