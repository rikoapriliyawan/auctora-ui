<?php

namespace App\Http\Controllers;

use App\Services\AdminApi;
use App\Services\ApiClient;
use Carbon\Carbon;

class AdminDasborController extends Controller
{
    private const TERBAYAR = ['dibayar', 'diproses', 'dikirim', 'selesai'];

    public function index(AdminApi $api)
    {
        $ps = $api->panggil('pesanan', 'GET', '/toko/admin/pesanan');
        $pr = $api->panggil('stok', 'GET', '/admin/produk');

        $galat = null;
        if ($ps['status'] !== 200) {
            $galat = ApiClient::pesanGalat($ps);
        } elseif ($pr['status'] !== 200) {
            $galat = ApiClient::pesanGalat($pr);
        }

        $semua = collect($ps['status'] === 200 ? ($ps['data']['data'] ?? []) : []);
        $produk = collect($pr['status'] === 200 ? ($pr['data']['data'] ?? []) : []);
        $hari = now('Asia/Jakarta')->toDateString();

        $terbayar = $semua->filter(fn ($o) => in_array($o['status'], self::TERBAYAR, true));
        $hariIni = $semua->filter(fn ($o) => ! empty($o['dibuat']) && Carbon::parse($o['dibuat'])->timezone('Asia/Jakarta')->toDateString() === $hari);

        $terlaris = $terbayar->flatMap(fn ($o) => $o['items'])->groupBy('nama')
            ->map(fn ($g) => (int) $g->sum('qty'))->sortDesc()->take(5);

        $menipis = $produk->flatMap(fn ($p) => collect($p['varian'] ?? [])
            ->filter(fn ($v) => $v['stok'] <= 5)
            ->map(fn ($v) => ['produk' => $p['nama'], 'ukuran' => $v['ukuran'], 'warna' => $v['warna'], 'stok' => (int) $v['stok']]))
            ->sortBy('stok')->take(10)->values();

        return view('admin.dasbor', [
            'galat' => $galat,
            'jumlahHariIni' => $hariIni->count(),
            'omzetHariIni' => (int) $hariIni->filter(fn ($o) => in_array($o['status'], self::TERBAYAR, true))->sum('total'),
            'omzetTotal' => (int) $terbayar->sum('total'),
            'menunggu' => $semua->where('status', 'menunggu_pembayaran')->count(),
            'perStatus' => $semua->groupBy('status')->map(fn ($g) => $g->count()),
            'terlaris' => $terlaris,
            'menipis' => $menipis,
            'jumlahPesanan' => $semua->count(),
        ]);
    }
}
