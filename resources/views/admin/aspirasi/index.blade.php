@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="card-title">Data Aspirasi</h3>
            </div>

            <div class="card-body">

                {{-- ALERT SUKSES --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="table table-bordered table-striped">
                    <thead class="bg-light">
                        <tr>
                            <th width="50px">No</th>
                            <th>Nama</th>
                            <th>Aspirasi</th>
                            <th width="120px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($aspirasi as $i => $a)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $a->anggota->nama }}</td>
                                <td>{{ $a->isi_aspirasi }}</td>
                                <td>
                                    <form action="/admin/aspirasi/{{ $a->id }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus aspirasi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection
