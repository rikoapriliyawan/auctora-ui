<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use App\Services\TokoApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function form(TokoApi $api)
    {
        $keranjang = session('keranjang', []);
        if (! $keranjang) {
            return redirect()->route('keranjang');
        }

        $r = $api->panggil('pesanan', 'GET', '/toko/kota');
        $ok = $r['status'] === 200;

        return view('toko.checkout', [
            'keranjang' => $keranjang,
            'kota' => $ok ? ($r['data']['data'] ?? []) : [],
            'galatKota' => $ok ? null : 'Daftar kota tidak dapat dimuat. Muat ulang halaman.',
            'subtotal' => array_sum(array_map(fn ($i) => $i['harga'] * $i['qty'], $keranjang)),
        ]);
    }

    public function ongkir(Request $request, TokoApi $api): JsonResponse
    {
        $d = $request->validate(['kota' => 'required|string|max:80']);
        $berat = array_sum(array_map(fn ($i) => $i['berat_gram'] * $i['qty'], session('keranjang', [])));

        if ($berat < 1) {
            return response()->json(['detail' => 'Keranjang kosong.'], 422);
        }

        $r = $api->panggil('pesanan', 'GET', '/toko/ongkir', ['kota' => $d['kota'], 'berat_gram' => $berat]);

        return response()->json($r['data'], $r['status']);
    }

    public function simpan(Request $request, TokoApi $api)
    {
        $keranjang = session('keranjang', []);
        if (! $keranjang) {
            return redirect()->route('keranjang');
        }

        $d = $request->validate([
            'nama' => 'required|string|max:100',
            'wa' => 'required|string|max:25',
            'alamat' => 'required|string|max:300',
            'kota' => 'required|string|max:80',
            'kode_pos' => 'nullable|digits_between:4,10',
            'kurir' => 'required|string|max:60',
            'catatan' => 'nullable|string|max:200',
            'metode_bayar' => 'required|in:transfer_bank,midtrans',
        ]);

        $items = array_values(array_map(fn ($i) => ['varian_id' => $i['varian_id'], 'qty' => $i['qty']], $keranjang));
        $r = $api->panggil('pesanan', 'POST', '/toko/checkout', $d + ['items' => $items]);

        if ($r['status'] !== 201) {
            return back()->withInput()->with('galat', ApiClient::pesanGalat($r));
        }

        $p = $r['data']['data'];
        session()->forget('keranjang');
        session(['pesanan_terakhir' => ['kode' => $p['kode'], 'wa' => $p['wa']]]);

        return redirect()->route('checkout.selesai', $p['kode']);
    }

    public function selesai(string $kode, TokoApi $api)
    {
        $t = session('pesanan_terakhir');
        if (! $t || $t['kode'] !== $kode) {
            return redirect()->route('lacak');
        }

        $p = $api->panggil('pesanan', 'GET', '/toko/pesanan/'.$kode, ['wa' => $t['wa']]);
        if ($p['status'] !== 200) {
            return redirect()->route('lacak')->with('galat', 'Pesanan tidak dapat dimuat. Cari lewat nomor WhatsApp.');
        }

        $rek = $api->panggil('pembayaran', 'GET', '/toko/rekening');

        return view('toko.selesai', [
            'p' => $p['data']['data'],
            'rekening' => $rek['status'] === 200 ? ($rek['data']['data'] ?? []) : [],
        ]);
    }
}
