<?php

namespace App\Http\Controllers;

use App\Services\AdminApi;
use App\Services\ApiClient;
use Illuminate\Http\Request;

class AdminProdukController extends Controller
{
    // ---------- Produk ----------

    public function index(AdminApi $api)
    {
        $r = $api->panggil('stok', 'GET', '/admin/produk');
        $ok = $r['status'] === 200;

        return view('admin.produk', [
            'produk' => $ok ? ($r['data']['data'] ?? []) : [],
            'galat' => $ok ? null : ApiClient::pesanGalat($r),
        ]);
    }

    public function baru(AdminApi $api)
    {
        return $this->form($api, null);
    }

    public function ubah(string $id, AdminApi $api)
    {
        $r = $api->panggil('stok', 'GET', '/admin/produk/'.$id);
        if ($r['status'] !== 200) {
            return redirect()->route('admin.produk')->with('galat', ApiClient::pesanGalat($r));
        }

        return $this->form($api, $r['data']['data']);
    }

    public function simpan(Request $request, AdminApi $api)
    {
        return $this->kirimProduk($request, $api, '/admin/produk', 'Produk ditambahkan.');
    }

    public function perbarui(Request $request, string $id, AdminApi $api)
    {
        return $this->kirimProduk($request, $api, '/admin/produk/'.$id, 'Produk diperbarui.');
    }

    public function hapus(string $id, AdminApi $api)
    {
        $r = $api->panggil('stok', 'DELETE', '/admin/produk/'.$id);

        return redirect()->route('admin.produk')->with($r['status'] === 200 ? 'ok' : 'galat', $r['status'] === 200 ? 'Produk dihapus.' : ApiClient::pesanGalat($r));
    }

    // ---------- Kategori ----------

    public function kategori(AdminApi $api)
    {
        $r = $api->panggil('stok', 'GET', '/admin/kategori');
        $ok = $r['status'] === 200;

        return view('admin.kategori', [
            'kategori' => $ok ? ($r['data']['data'] ?? []) : [],
            'galat' => $ok ? null : ApiClient::pesanGalat($r),
        ]);
    }

    public function kategoriSimpan(Request $request, AdminApi $api)
    {
        return $this->kirimKategori($request, $api, '/admin/kategori', 'Kategori ditambahkan.');
    }

    public function kategoriPerbarui(Request $request, string $id, AdminApi $api)
    {
        return $this->kirimKategori($request, $api, '/admin/kategori/'.$id, 'Kategori diperbarui.');
    }

    public function kategoriHapus(string $id, AdminApi $api)
    {
        $r = $api->panggil('stok', 'DELETE', '/admin/kategori/'.$id);

        return redirect()->route('admin.kategori')->with($r['status'] === 200 ? 'ok' : 'galat', $r['status'] === 200 ? 'Kategori dihapus.' : ApiClient::pesanGalat($r));
    }

    // ---------- Pembantu ----------

    private function form(AdminApi $api, ?array $produk)
    {
        $k = $api->panggil('stok', 'GET', '/admin/kategori');

        return view('admin.produk-form', [
            'produk' => $produk,
            'kategori' => $k['status'] === 200 ? ($k['data']['data'] ?? []) : [],
        ]);
    }

    private function kirimProduk(Request $request, AdminApi $api, string $path, string $pesan)
    {
        $d = $request->validate([
            'kategori_id' => 'nullable|uuid',
            'nama' => 'required|string|max:120',
            'deskripsi' => 'nullable|string|max:2000',
            'harga' => 'required|integer|min:1',
            'harga_diskon' => 'nullable|integer|min:1|lt:harga',
            'berat_gram' => 'required|integer|min:1|max:50000',
            'aktif' => 'nullable|in:0,1',
            'hapus_gambar' => 'nullable|in:0,1',
            'varian_json' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1900',
        ]);

        return $this->teruskan($request, $api, $path, $d, 'admin.produk', $pesan);
    }

    private function kirimKategori(Request $request, AdminApi $api, string $path, string $pesan)
    {
        $d = $request->validate([
            'nama' => 'required|string|max:80',
            'hapus_gambar' => 'nullable|in:0,1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1900',
        ]);

        return $this->teruskan($request, $api, $path, $d, 'admin.kategori', $pesan);
    }

    private function teruskan(Request $request, AdminApi $api, string $path, array $d, string $rute, string $pesan)
    {
        $data = [];
        foreach ($d as $k => $v) {
            if ($k !== 'gambar' && $v !== null) {
                $data[$k] = (string) $v;
            }
        }

        $r = $api->panggil('stok', 'POST', $path, $data, $request->file('gambar'));

        if (! in_array($r['status'], [200, 201], true)) {
            return back()->withInput($request->except('gambar'))->with('galat', ApiClient::pesanGalat($r));
        }

        return redirect()->route($rute)->with('ok', $pesan);
    }
}
