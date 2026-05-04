<?php
namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function profil()
    {
        $id = request()->cookie('anggota_id');

        // 🔐 proteksi
        if (! $id) {
            return redirect('/login');
        }

        $anggota = Anggota::find($id);

        // tambahan keamanan
        if (! $anggota) {
            return redirect('/login');
        }

        return view('admin.anggota.profil', compact('anggota'));
    }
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
            'nama'     => 'required',
            'nim'      => 'required',
            'jurusan'  => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:5',
        ]);

        Anggota::create([
            'nama'     => $request->nama,
            'nim'      => $request->nim,
            'jurusan'  => $request->jurusan,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'anggota', // 🔥 WAJIB
        ]);

        return redirect('/login')->with('success', 'Pendaftaran berhasil, silakan login!');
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
            'nama'    => 'required',
            'nim'     => 'required',
            'jurusan' => 'required',
            'email'   => 'required|email',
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
