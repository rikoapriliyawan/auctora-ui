<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Http;

class AdminUnggah
{
    /**
     * Kirim beberapa gambar (gambar[]) ke layanan Stok dengan token pemilik.
     *
     * @return array{status: int, data: array}
     */
    public function kirim(string $path, array $data, array $files): array
    {
        $url = rtrim((string) config('auctora.layanan.stok'), '/').$path;
        $http = Http::acceptJson()->timeout(60);
        if (session('token')) {
            $http = $http->withToken(session('token'));
        }
        foreach ($files as $f) {
            $http = $http->attach('gambar[]', (string) file_get_contents($f->getRealPath()), $f->getClientOriginalName());
        }

        try {
            $r = $http->post($url, $data);
        } catch (ConnectionException $e) {
            return ['status' => 503, 'data' => ['detail' => 'Layanan stok tidak dapat dihubungi.']];
        }

        $hasil = ['status' => $r->status(), 'data' => $r->json() ?? []];

        if ($hasil['status'] === 401) {
            session()->forget(['token', 'pengguna', 'token_exp']);

            throw new HttpResponseException(
                redirect()->route('login')->with('galat', $hasil['data']['detail'] ?? 'Sesi Anda berakhir. Silakan masuk kembali.')
            );
        }

        return $hasil;
    }
}
