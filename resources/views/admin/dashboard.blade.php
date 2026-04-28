@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <h3 class="mb-4">Dashboard</h3>

        <div class="row">

            <!-- CARD ANGGOTA -->
            <div class="col-lg-6 col-12">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $totalAnggota }}</h3>
                        <p>Total Anggota</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="/admin/anggota" class="small-box-footer">
                        Lihat Data <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- CARD ASPIRASI -->
            <div class="col-lg-6 col-12">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $totalAspirasi }}</h3>
                        <p>Total Aspirasi</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <a href="/admin/aspirasi" class="small-box-footer">
                        Lihat Data <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

        </div>

    </div>
@endsection
