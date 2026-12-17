<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request, ApiClient $api)
    {
        $filter = array_filter($request->only(['dari', 'sampai']));
        $galat = null;

        $p = $api->panggil('pesanan', 'GET', '/pesanan', $filter);
        $daftar = [];
        if ($p['status'] === 200) {
            $daftar = $p['data']['data'] ?? [];
        } else {
            $galat = ApiClient::pesanGalat($p);
        }

        $b = $api->panggil('pembayaran', 'GET', '/pembayaran');
        $pembayaran = collect($b['status'] === 200 ? ($b['data']['data'] ?? []) : [])->keyBy('pesanan_id');
        if ($b['status'] !== 200) {
            $galat = trim(($galat ?? '').' '.ApiClient::pesanGalat($b));
        }

        return view('transaksi.index', compact('daftar', 'pembayaran', 'galat'));
    }

    public function show(string $id, ApiClient $api)
    {
        $p = $api->panggil('pesanan', 'GET', "/pesanan/{$id}");

        if ($p['status'] !== 200) {
            return redirect()->route('transaksi.index')->with('galat', ApiClient::pesanGalat($p));
        }

        $b = $api->panggil('pembayaran', 'GET', '/pembayaran');
        $pembayaran = collect($b['data']['data'] ?? [])->firstWhere('pesanan_id', $id);

        $bank = [];
        if (!$pembayaran && ($p['data']['status'] ?? null) === 'menunggu_pembayaran') {
            $bank = $api->panggil('pembayaran','GET','/rekening-bank',[],false)['data']['data'] ?? [];
        }
        return view('transaksi.show', ['pesanan' => $p['data'], 'pembayaran' => $pembayaran, 'bank'=>$bank]);
    }

    public function konfirmasi(Request $request, string $id, ApiClient $api)
    {
        $data = $request->validate([
            'pembayaran_id' => ['required', 'uuid'],
            'nominal_diterima' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $cek = $api->panggil('pembayaran', 'GET', '/pembayaran/'.$data['pembayaran_id']);
        if ($cek['status'] !== 200 || ($cek['data']['pesanan_id'] ?? null) !== $id) {
            return back()->with('galat','Pembayaran tidak cocok dengan pesanan ini.');
        }
        $r = $api->panggil('pembayaran', 'POST', "/pembayaran/{$data['pembayaran_id']}/konfirmasi", [
            'nominal_diterima' => (int) $data['nominal_diterima'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        if ($r['status'] === 200) {
            return back()->with('sukses', 'Pembayaran dikonfirmasi. Event stok dan status pesanan diproses terpisah.');
        }

        return back()->with('galat', ApiClient::pesanGalat($r));
    }
}
