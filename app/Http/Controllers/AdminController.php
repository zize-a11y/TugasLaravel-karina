<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Aspirasi;

class AdminController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::count();
        $totalAspirasi = Aspirasi::count();

        return view('admin.dashboard', compact('totalAnggota', 'totalAspirasi'));
        if (!session('login')) {
        return redirect('/login');
    }

    // lanjutkan kalau sudah login
    $totalAnggota = \App\Models\Anggota::count();
    $totalAspirasi = \App\Models\Aspirasi::count();

    return view('admin.dashboard', compact('totalAnggota', 'totalAspirasi'));
    }




}
