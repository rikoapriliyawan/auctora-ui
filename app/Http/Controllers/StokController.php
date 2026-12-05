<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index(ApiClient $api)
    {
        $r = $api->panggil('stok', 'GET', '/barang');

        return view('stok.index', [
            'barang' => $r['status'] === 200 ? ($r['data']['data'] ?? []) : [],
            'galat' => $r['status'] === 200 ? null : ApiClient::pesanGalat($r),
        ]);
    }

    public function update(Request $request, string $id, ApiClient $api)
    {
        $data = $request->validate(['stok' => ['required', 'integer', 'min:0']]);

        $r = $api->panggil('stok', 'PATCH', "/barang/{$id}/stok", ['stok' => (int) $data['stok']]);

        if ($r['status'] === 200) {
            return back()->with('sukses', 'Stok '.($r['data']['nama'] ?? 'barang').' diperbarui menjadi '.$r['data']['stok'].'.');
        }

        return back()->with('galat', ApiClient::pesanGalat($r));
    }
}
