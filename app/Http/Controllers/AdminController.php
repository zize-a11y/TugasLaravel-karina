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
    }
}
