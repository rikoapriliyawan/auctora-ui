<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    private const KUNCI = 'keranjang';

    public function index()
    {
        return view('toko.keranjang');
    }

    public function ringkas(): JsonResponse
    {
        return response()->json($this->ringkasan(session(self::KUNCI, [])));
    }

    public function tambah(Request $request, ApiClient $api): JsonResponse
    {
        $d = $request->validate([
            'produk_id' => 'required|uuid',
            'varian_id' => 'required|uuid',
            'qty' => 'nullable|integer|min:1|max:99',
        ]);

        $res = $api->panggil('stok', 'GET', '/katalog/produk/'.$d['produk_id'], [], false);
        if ($res['status'] === 503) {
            return response()->json(['pesan' => 'Katalog tidak dapat dihubungi'], 503);
        }
        if ($res['status'] !== 200) {
            return response()->json(['pesan' => 'Produk tidak ditemukan'], 404);
        }

        $p = $res['data']['data'];
        $v = collect($p['varian'] ?? [])->firstWhere('id', $d['varian_id']);
        if (! $v) {
            return response()->json(['pesan' => 'Varian tidak ditemukan'], 422);
        }

        $keranjang = session(self::KUNCI, []);
        $kunci = $v['id'];
        $qtyBaru = ($keranjang[$kunci]['qty'] ?? 0) + ($d['qty'] ?? 1);

        if ($v['stok'] < 1 || $qtyBaru > $v['stok']) {
            return response()->json(['pesan' => 'Stok tidak mencukupi (tersisa '.$v['stok'].')'], 422);
        }

        $keranjang[$kunci] = [
            'kunci' => $kunci,
            'produk_id' => $p['id'],
            'varian_id' => $v['id'],
            'nama' => $p['nama'],
            'ukuran' => $v['ukuran'],
            'warna' => $v['warna'],
            'harga' => (int) $p['harga_efektif'],
            'berat_gram' => (int) $p['berat_gram'],
            'stok' => (int) $v['stok'],
            'qty' => $qtyBaru,
        ];
        session([self::KUNCI => $keranjang]);

        return response()->json($this->ringkasan($keranjang));
    }

    public function ubah(Request $request, string $kunci): JsonResponse
    {
        $d = $request->validate(['qty' => 'required|integer|min:1|max:99']);
        $keranjang = session(self::KUNCI, []);

        if (! isset($keranjang[$kunci])) {
            return response()->json(['pesan' => 'Item tidak ada di keranjang'], 404);
        }
        if ($d['qty'] > $keranjang[$kunci]['stok']) {
            return response()->json(['pesan' => 'Stok tidak mencukupi (tersisa '.$keranjang[$kunci]['stok'].')'], 422);
        }

        $keranjang[$kunci]['qty'] = $d['qty'];
        session([self::KUNCI => $keranjang]);

        return response()->json($this->ringkasan($keranjang));
    }

    public function hapus(string $kunci): JsonResponse
    {
        $keranjang = session(self::KUNCI, []);
        unset($keranjang[$kunci]);
        session([self::KUNCI => $keranjang]);

        return response()->json($this->ringkasan($keranjang));
    }

    private function ringkasan(array $keranjang): array
    {
        return [
            'jumlah' => array_sum(array_column($keranjang, 'qty')),
            'total' => array_sum(array_map(fn ($i) => $i['harga'] * $i['qty'], $keranjang)),
            'item' => array_values($keranjang),
        ];
    }
}
