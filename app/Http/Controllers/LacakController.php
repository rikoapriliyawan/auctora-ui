<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use App\Services\TokoApi;
use Illuminate\Http\Request;

class LacakController extends Controller
{
    public function index(Request $request, TokoApi $api)
    {
        $wa = trim((string) $request->query('wa', ''));
        $pesanan = null;
        $galat = null;

        if ($wa !== '') {
            $r = $api->panggil('pesanan', 'GET', '/toko/lacak', ['wa' => $wa]);
            if ($r['status'] === 200) {
                $pesanan = $r['data']['data'] ?? [];
            } else {
                $galat = ApiClient::pesanGalat($r);
            }
        }

        return view('toko.lacak', compact('wa', 'pesanan', 'galat'));
    }
}
