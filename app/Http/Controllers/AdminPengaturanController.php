<?php

namespace App\Http\Controllers;

use App\Services\AdminApi;
use App\Services\ApiClient;
use Illuminate\Http\Request;

class AdminPengaturanController extends Controller
{
    // ---------- Tarif ongkir ----------

    public function tarif(AdminApi $api)
    {
        $r = $api->panggil('pesanan', 'GET', '/toko/admin/tarif');
        $ok = $r['status'] === 200;

        return view('admin.tarif', ['tarif' => $ok ? ($r['data']['data'] ?? []) : [], 'galat' => $ok ? null : ApiClient::pesanGalat($r)]);
    }

    public function tarifSimpan(Request $request, AdminApi $api)
    {
        $d = $request->validate([
            'kota' => 'required|string|max:80',
            'kurir' => 'required|string|max:60',
            'biaya_per_kg' => 'required|integer|min:0|max:10000000',
        ]);
        $r = $api->panggil('pesanan', 'POST', '/toko/admin/tarif', ['kota' => $d['kota'], 'kurir' => $d['kurir'], 'biaya_per_kg' => (int) $d['biaya_per_kg']]);

        return $this->balas($r, 'admin.tarif', 'Tarif disimpan.', $request);
    }

    public function tarifHapus(string $id, AdminApi $api)
    {
        $r = $api->panggil('pesanan', 'DELETE', '/toko/admin/tarif/'.$id);

        return $this->balas($r, 'admin.tarif', 'Tarif dihapus.');
    }

    // ---------- Rekening bank ----------

    public function rekening(AdminApi $api)
    {
        $r = $api->panggil('pembayaran', 'GET', '/toko/admin/rekening');
        $ok = $r['status'] === 200;

        return view('admin.rekening', ['rekening' => $ok ? ($r['data']['data'] ?? []) : [], 'galat' => $ok ? null : ApiClient::pesanGalat($r)]);
    }

    public function rekeningSimpan(Request $request, AdminApi $api)
    {
        $r = $api->panggil('pembayaran', 'POST', '/toko/admin/rekening', $this->bacaRekening($request));

        return $this->balas($r, 'admin.rekening', 'Rekening ditambahkan.', $request);
    }

    public function rekeningPerbarui(Request $request, string $id, AdminApi $api)
    {
        $r = $api->panggil('pembayaran', 'PATCH', '/toko/admin/rekening/'.$id, $this->bacaRekening($request));

        return $this->balas($r, 'admin.rekening', 'Rekening diperbarui.', $request);
    }

    public function rekeningHapus(string $id, AdminApi $api)
    {
        $r = $api->panggil('pembayaran', 'DELETE', '/toko/admin/rekening/'.$id);

        return $this->balas($r, 'admin.rekening', 'Rekening dihapus.');
    }

    // ---------- Pembantu ----------

    private function bacaRekening(Request $request): array
    {
        $d = $request->validate([
            'bank' => 'required|string|max:50',
            'nomor' => ['required', 'regex:/^[0-9 \-]{5,30}$/'],
            'atas_nama' => 'required|string|max:100',
        ]);

        return $d + ['aktif' => $request->boolean('aktif')];
    }

    private function balas(array $r, string $rute, string $pesan, ?Request $request = null)
    {
        if (! in_array($r['status'], [200, 201], true)) {
            $balik = back()->with('galat', ApiClient::pesanGalat($r));

            return $request ? $balik->withInput() : $balik;
        }

        return redirect()->route($rute)->with('ok', $pesan);
    }
}
