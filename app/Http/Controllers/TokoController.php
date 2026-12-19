<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index(Request $request, ApiClient $api)
    {
        $kat = $api->panggil('stok', 'GET', '/katalog/kategori', [], false);
        $prd = $api->panggil('stok', 'GET', '/katalog/produk', array_filter([
            'kategori' => $request->query('kategori'),
            'q' => $request->query('q'),
        ]), false);

        $galat = null;
        if ($kat['status'] !== 200 || $prd['status'] !== 200) {
            $galat = 'Katalog sedang tidak dapat dimuat. Coba lagi sebentar.';
        }

        return view('toko.katalog', [
            'kategori' => $kat['data']['data'] ?? [],
            'produk' => $prd['data']['data'] ?? [],
            'galat' => $galat,
            'beranda' => ! $request->query('kategori') && ! $request->query('q'),
        ]);
    }

    public function detail(string $id, ApiClient $api)
    {
        $r = $api->panggil('stok', 'GET', '/katalog/produk/'.$id, [], false);

        if ($r['status'] === 404) {
            abort(404);
        }

        $ok = $r['status'] === 200 && ! empty($r['data']['data']);

        return view('toko.produk', [
            'p' => $ok ? $r['data']['data'] : null,
            'galat' => $ok ? null : 'Produk sedang tidak dapat dimuat. Coba lagi sebentar.',
        ]);
    }
}
