<!DOCTYPE html>
<html>

<head>
    <title>Admin Himpunan</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini">

    <div class="wrapper">

        <!-- 🔝 NAVBAR -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">

            <!-- tombol sidebar -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <!-- judul -->
            <span class="navbar-brand ml-2">Sistem Himpunan</span>

            <!-- kanan -->
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a href="/" class="nav-link">
                        <i class="fas fa-home"></i>
                    </a>
                </li>
            </ul>

        </nav>

        <!-- 📌 SIDEBAR -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">

            <!-- logo -->
            <a href="/admin" class="brand-link text-center">
                <span class="brand-text font-weight-light">ADMIN PANEL</span>
            </a>

            <div class="sidebar">

                <!-- menu -->
                <nav>
                    <ul class="nav nav-pills nav-sidebar flex-column">

                        <li class="nav-item">
                            <a href="/admin" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/anggota"
                                class="nav-link {{ request()->is('admin/anggota*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Anggota</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/aspirasi"
                                class="nav-link {{ request()->is('admin/aspirasi*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-comments"></i>
                                <p>Aspirasi</p>
                            </a>
                        </li>

                    </ul>
                </nav>

            </div>
        </aside>

        <!-- 🧾 CONTENT -->
        <div class="content-wrapper p-3">

            <!-- header kecil -->
            <div class="content-header">
                <div class="container-fluid">
                    <h4>@yield('title', 'Halaman')</h4>
                </div>
            </div>

            <!-- isi -->
            <section class="content">
                @yield('content')
            </section>

        </div>

        <!-- 🔻 FOOTER -->
        <footer class="main-footer text-center">
            <strong>© {{ date('Y') }} Sistem Himpunan</strong>
        </footer>

    </div>

    <!-- JS -->
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

</body>

</html>
