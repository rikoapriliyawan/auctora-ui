<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class TokoApi
{
    /**
     * Panggilan publik (tanpa token) ke layanan Pesanan atau Pembayaran.
     *
     * @return array{status: int, data: array}
     */
    public function panggil(string $layanan, string $metode, string $path, array $data = []): array
    {
        $url = rtrim((string) config("toko.{$layanan}_url"), '/').$path;
        $http = Http::acceptJson()->timeout(8);

        try {
            $r = $metode === 'GET' ? $http->get($url, $data) : $http->send($metode, $url, ['json' => $data]);
        } catch (ConnectionException $e) {
            return ['status' => 503, 'data' => ['detail' => "Layanan {$layanan} tidak dapat dihubungi. Coba lagi sebentar."]];
        }

        return ['status' => $r->status(), 'data' => $r->json() ?? []];
    }
}
