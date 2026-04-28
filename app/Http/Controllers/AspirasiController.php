<?php
namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    // 🔹 ADMIN: tampilkan data
    public function index()
    {
        $aspirasi = Aspirasi::with('anggota')->get();
        return view('admin.aspirasi.index', compact('aspirasi'));
    }

    // 🔹 USER: form aspirasi
    public function create()
    {
        $anggota = Anggota::all();
        return view('admin.aspirasi.create', compact('anggota'));
    }

    // 🔹 SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'anggota_id'   => 'required',
            'isi_aspirasi' => 'required',
        ]);

        Aspirasi::create($request->all());

        return redirect('/aspirasi')->with('success', 'Aspirasi berhasil dikirim!');
    }

    // 🔹 DETAIL
    public function show($id)
    {
        $aspirasi = Aspirasi::with('anggota')->findOrFail($id);
        return view('admin.aspirasi.show', compact('aspirasi'));
    }

    // 🔹 EDIT
    public function edit($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        $anggota  = Anggota::all();

        return view('admin.aspirasi.edit', compact('aspirasi', 'anggota'));
    }

    // 🔹 UPDATE
    public function update(Request $request, $id)
    {
        $aspirasi = Aspirasi::findOrFail($id);

        $request->validate([
            'anggota_id'   => 'required',
            'isi_aspirasi' => 'required',
        ]);

        $aspirasi->update($request->all());

        return redirect('/admin/aspirasi')->with('success', 'Aspirasi berhasil diupdate!');
    }

    // 🔹 HAPUS
    public function destroy($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->delete();

        return redirect('/admin/aspirasi')->with('success', 'Aspirasi berhasil dihapus!');
    }
}