<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function form(ApiClient $api)
    {
        $r = $api->panggil('stok', 'GET', '/barang');

        return view('pos', [
            'barang' => $r['status'] === 200 ? ($r['data']['data'] ?? []) : [],
            'galatMuat' => $r['status'] === 200 ? null : ApiClient::pesanGalat($r),
        ]);
    }

    public function simpan(Request $request, ApiClient $api)
    {
        $request->validate([
            'nama_pelanggan' => ['nullable', 'string', 'max:100'],
            'jumlah' => ['nullable', 'array'],
            'jumlah.*' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ]);

        $item = collect($request->input('jumlah', []))
            ->filter(fn ($j) => (int) $j > 0)
            ->map(fn ($j, $id) => ['barang_id' => (string) $id, 'jumlah' => (int) $j])
            ->values()
            ->all();

        if ($item === []) {
            return back()->withInput()->with('galat', 'Pilih minimal satu barang dengan jumlah lebih dari 0.');
        }

        $p = $api->panggil('pesanan', 'POST', '/pesanan', [
            'nama_pelanggan' => $request->input('nama_pelanggan'),
            'item' => $item,
        ]);

        if ($p['status'] !== 201) {
            return back()->withInput()->with('galat', ApiClient::pesanGalat($p));
        }

        $b = $api->panggil('pembayaran', 'POST', '/pembayaran', [
            'pesanan_id' => $p['data']['id'],
            'nominal' => $p['data']['total'],
            'metode' => 'transfer_bank',
        ]);

        if ($b['status'] !== 201) {
            return redirect()->route('pos.baru')->with('galat',
                'Pesanan '.$p['data']['id'].' tersimpan, tetapi pembayaran gagal dicatat: '.ApiClient::pesanGalat($b));
        }

        return redirect()->route('pos.baru')->with('struk', ['pesanan' => $p['data'], 'pembayaran' => $b['data']]);
    }
}
