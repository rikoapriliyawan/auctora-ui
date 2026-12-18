<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;

class HalamanController extends Controller
{
    public function tampil(string $slug, ApiClient $api)
    {
        $r = $api->panggil('stok', 'GET', '/katalog/halaman/'.$slug, [], false);

        if ($r['status'] === 404) {
            abort(404);
        }

        $ok = $r['status'] === 200 && ! empty($r['data']['data']);

        return view('toko.halaman', [
            'h' => $ok ? $r['data']['data'] : null,
            'galat' => $ok ? null : 'Halaman sedang tidak dapat dimuat. Coba lagi sebentar.',
        ]);
    }
}
