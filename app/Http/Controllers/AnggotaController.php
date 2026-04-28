<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    // 🔹 TAMPILKAN DATA (ADMIN)
    public function index()
    {
        $anggota = Anggota::all();
        return view('admin.anggota.index', compact('anggota'));
    }

    // 🔹 FORM PENDAFTARAN (USER)
    public function create()
    {
        return view('admin.anggota.create');
    }

    // 🔹 SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'jurusan' => 'required',
            'email' => 'required|email'
        ]);

        Anggota::create($request->all());

        return redirect('/daftar')->with('success', 'Pendaftaran berhasil!');
    }

    // 🔹 DETAIL (OPSIONAL)
    public function show($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('admin.anggota.show', compact('anggota'));
    }

    // 🔹 FORM EDIT (ADMIN)
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('admin.anggota.edit', compact('anggota'));
    }

    // 🔹 UPDATE DATA
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'jurusan' => 'required',
            'email' => 'required|email'
        ]);

        $anggota->update($request->all());

        return redirect('/admin/anggota')->with('success', 'Data berhasil diupdate!');
    }

    // 🔹 HAPUS DATA
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect('/admin/anggota')->with('success', 'Data berhasil dihapus!');
    }
}
