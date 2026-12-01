<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('id_user')) {
            if (str_contains(strtolower(session('nama_role')), 'kasir')) {
                return redirect()->route('penjualan.index');
            }
            return redirect()->route('master.index');
        }

        return view('auth.login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Verifikasi kredensial & deteksi role otomatis melalui Stored Procedure
        $user = DB::select('CALL sp_login_user(?, ?)', [
            $request->username,
            $request->password,
        ]);

        if (empty($user)) {
            return back()->with('error', 'Username atau Password salah!');
        }

        $akun = $user[0];

        session([
            'id_user'       => $akun->id_user,
            'nama_username' => $akun->nama_username,
            'nama_role'     => $akun->nama_role,
        ]);

        if (str_contains(strtolower($akun->nama_role), 'kasir')) {
            return redirect()->route('penjualan.index')->with('success', 'Login berhasil sebagai ' . $akun->nama_username);
        }

        return redirect()->route('master.index')->with('success', 'Login berhasil sebagai ' . $akun->nama_username);
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
