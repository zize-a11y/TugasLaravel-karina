<!DOCTYPE html>
<html>

<head>
    <title>Kirim Aspirasi</title>

    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition">

    <div class="container mt-5">

        <div class="card">
            <div class="card-header bg-success text-white">
                <h4>Form Aspirasi Mahasiswa</h4>
            </div>

            <div class="card-body">

                {{-- ALERT SUKSES --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- ERROR VALIDASI --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/aspirasi" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Pilih Anggota</label>
                        <select name="anggota_id" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($anggota as $a)
                                <option value="{{ $a->id }}">{{ $a->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Isi Aspirasi</label>
                        <textarea name="isi_aspirasi" class="form-control" rows="4" required></textarea>
                    </div>

                    <button class="btn btn-success mt-2">Kirim</button>
                    <a href="/" class="btn btn-secondary mt-2">Kembali</a>

                </form>

            </div>
        </div>

    </div>

    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

</body>

</html>
