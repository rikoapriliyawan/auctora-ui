<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function form()
    {
        if (session('pengguna')) {
            return redirect('/');
        }

        return view('login');
    }

    public function masuk(Request $request, ApiClient $api)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $r = $api->panggil('auth', 'POST', '/auth/login', $data, false);

        if ($r['status'] !== 200) {
            return back()->withInput($request->only('username'))->with('galat', ApiClient::pesanGalat($r));
        }

        $request->session()->regenerate();
        session([
            'token' => $r['data']['access_token'],
            'pengguna' => $r['data']['pengguna'],
            'token_exp' => time() + (int) $r['data']['expires_in'],
        ]);

        return redirect('/');
    }

    public function keluar(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Anda sudah keluar.');
    }
}
