<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class AdminApi
{
    /**
     * Panggilan ber-token pemilik. Dengan $file, dikirim sebagai multipart (data harus datar).
     *
     * @return array{status: int, data: array}
     */
    public function panggil(string $layanan, string $metode, string $path, array $data = [], ?UploadedFile $file = null): array
    {
        $url = rtrim((string) config("auctora.layanan.{$layanan}"), '/').$path;
        $http = Http::acceptJson()->timeout(20);
        if (session('token')) {
            $http = $http->withToken(session('token'));
        }

        try {
            if ($file) {
                $r = $http->attach('gambar', (string) file_get_contents($file->getRealPath()), $file->getClientOriginalName())->post($url, $data);
            } elseif ($metode === 'GET') {
                $r = $http->get($url, $data);
            } else {
                $r = $http->send($metode, $url, ['json' => $data]);
            }
        } catch (ConnectionException $e) {
            return ['status' => 503, 'data' => ['detail' => "Layanan {$layanan} tidak dapat dihubungi."]];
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
