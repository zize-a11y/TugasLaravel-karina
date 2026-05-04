<?php
namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // 🔹 FORM LOGIN
    public function loginForm()
    {
        return view('auth.login');
    }

    // 🔹 PROSES LOGIN
    public function login(Request $request)
    {
        $user = Anggota::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email atau password salah');
        }

        if ($user->role == 'admin') {
            Session::put('login', true);
            Session::put('user', $user);
            return redirect('/admin');
        }

        if ($user->role == 'anggota') {
            Cookie::queue('anggota_id', $user->id, 60);
            return redirect('/profil');
        }

        return redirect('/login'); // 🔥 penting
    }
    // 🔹 LOGOUT
    public function logout()
    {
        Session::flush();
        Cookie::queue(Cookie::forget('anggota_id'));

        return redirect('/');
    }
}
