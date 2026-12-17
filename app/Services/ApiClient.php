<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Http;

class ApiClient
{
    /**
     * @return array{status: int, data: array}
     */
    public function panggil(string $layanan, string $metode, string $path, array $data = [], bool $perluToken = true): array
    {
        $url = rtrim(config("auctora.layanan.{$layanan}"), '/').$path;
        $http = Http::acceptJson()->timeout($layanan === 'pembayaran' && str_ends_with($path, '/batal') ? 40 : 8);

        if ($perluToken && session('token')) {
            $http = $http->withToken(session('token'));
        }

        try {
            $respons = $metode === 'GET'
                ? $http->get($url, $data)
                : $http->send($metode, $url, ['json' => $data]);
        } catch (ConnectionException $e) {
            return ['status' => 503, 'data' => [
                'detail' => "Layanan {$layanan} tidak dapat dihubungi. Pastikan layanan sudah berjalan.",
            ]];
        }

        $hasil = ['status' => $respons->status(), 'data' => $respons->json() ?? []];

        if ($perluToken && $hasil['status'] === 401) {
            session()->forget(['token', 'pengguna', 'token_exp']);

            throw new HttpResponseException(
                redirect()->route('login')->with('galat', $hasil['data']['detail'] ?? 'Sesi Anda berakhir. Silakan masuk kembali.')
            );
        }

        return $hasil;
    }

    public static function pesanGalat(array $r): string
    {
        $d = $r['data'] ?? [];
        $pesan = $d['detail'] ?? $d['message'] ?? 'Terjadi kesalahan (kode '.$r['status'].').';

        if (! empty($d['errors']) && is_array($d['errors'])) {
            $tambahan = collect($d['errors'])
                ->map(fn ($e) => is_array($e) ? ($e['pesan'] ?? '') : '')
                ->filter()
                ->implode(' ');

            if ($tambahan !== '') {
                $pesan .= ' '.$tambahan;
            }
        }

        return $pesan;
    }
}
