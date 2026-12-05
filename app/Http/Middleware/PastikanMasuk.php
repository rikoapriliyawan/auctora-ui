<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanMasuk
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $pengguna = session('pengguna');
        $exp = (int) session('token_exp', 0);

        if (! $pengguna || ! session('token') || ($exp > 0 && time() >= $exp)) {
            $request->session()->forget(['token', 'pengguna', 'token_exp']);

            return redirect()->route('login')->with('galat', $pengguna
                ? 'Sesi Anda sudah berakhir. Silakan masuk kembali.'
                : 'Silakan masuk terlebih dahulu.');
        }

        if ($roles !== [] && ! in_array($pengguna['role'], $roles, true)) {
            abort(403, 'Role '.$pengguna['role'].' tidak berhak membuka halaman ini.');
        }

        return $next($request);
    }
}
