<?php

namespace App\Http\Controllers;

use App\Services\TokoApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function token(Request $request, TokoApi $api): JsonResponse
    {
        return $this->teruskan($request, $api, '/toko/midtrans/token');
    }

    public function sinkron(Request $request, TokoApi $api): JsonResponse
    {
        return $this->teruskan($request, $api, '/toko/midtrans/sinkron');
    }

    private function teruskan(Request $request, TokoApi $api, string $path): JsonResponse
    {
        $t = session('pesanan_terakhir');
        if (! $t || $t['kode'] !== (string) $request->input('kode')) {
            return response()->json(['detail' => 'Sesi pesanan tidak ditemukan. Cari pesanan lewat nomor WhatsApp.'], 403);
        }

        $r = $api->panggil('pembayaran', 'POST', $path, ['kode' => $t['kode'], 'wa' => $t['wa']]);

        return response()->json($r['data'], $r['status']);
    }
}
