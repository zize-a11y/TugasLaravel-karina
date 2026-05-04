<!DOCTYPE html>
<html>

<head>
    <title>Sistem Himpunan</title>

    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition">

    <div class="container mt-5">

        <!-- HEADER -->
        <div class="text-center mb-5">
            <h1 class="font-weight-bold">Sistem Informasi Himpunan</h1>
            <p class="text-muted">Aplikasi Pendaftaran & Aspirasi Mahasiswa</p>
        </div>

        <div class="row justify-content-center">

            <!-- LOGIN -->
            <div class="col-md-4">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <i class="fas fa-sign-in-alt fa-3x mb-3 text-primary"></i>
                        <h4>Login</h4>
                        <p>Masuk sebagai Admin atau Anggota</p>
                        <a href="/login" class="btn btn-primary btn-block">Login</a>
                    </div>
                </div>
            </div>

            <!-- DAFTAR -->
            <div class="col-md-4">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <i class="fas fa-user-plus fa-3x mb-3 text-success"></i>
                        <h4>Daftar Anggota</h4>
                        <p>Belum punya akun? Daftar di sini</p>
                        <a href="/daftar" class="btn btn-success btn-block">Daftar</a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

</body>

</html>
