<?php

namespace App\Http\Controllers;

use App\Services\AdminApi;
use App\Services\ApiClient;
use Illuminate\Http\Request;

class AdminHalamanController extends Controller
{
    private const NAMA = ['tentang-kami' => 'Tentang Kami', 'cara-belanja' => 'Cara Belanja'];

    public function form(string $slug, AdminApi $api)
    {
        $r = $api->panggil('stok', 'GET', '/admin/halaman/'.$slug);

        if ($r['status'] !== 200) {
            return redirect()->route('admin.pesanan')->with('galat', ApiClient::pesanGalat($r));
        }

        return view('admin.halaman', ['slug' => $slug, 'nama' => self::NAMA[$slug], 'h' => $r['data']['data']]);
    }

    public function simpan(Request $request, string $slug, AdminApi $api)
    {
        $d = $request->validate([
            'judul' => 'required|string|max:120',
            'konten' => 'nullable|string|max:50000',
            'hapus_gambar' => 'nullable|in:0,1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1900',
        ]);

        $data = ['judul' => $d['judul'], 'konten' => (string) ($d['konten'] ?? '')];
        if (($d['hapus_gambar'] ?? null) !== null) {
            $data['hapus_gambar'] = (string) $d['hapus_gambar'];
        }

        $r = $api->panggil('stok', 'POST', '/admin/halaman/'.$slug, $data, $request->file('gambar'));

        if (! in_array($r['status'], [200, 201], true)) {
            return back()->withInput($request->except('gambar'))->with('galat', ApiClient::pesanGalat($r));
        }

        return redirect()->route('admin.halaman', $slug)->with('ok', 'Halaman disimpan.');
    }
}
