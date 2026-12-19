<?php

namespace App\Http\Controllers;

use App\Services\AdminApi;
use App\Services\AdminUnggah;
use App\Services\ApiClient;
use Illuminate\Http\Request;

class AdminGaleriController extends Controller
{
    public function simpan(Request $request, string $id, AdminUnggah $unggah)
    {
        $d = $request->validate([
            'gambar' => 'required|array|min:1|max:10',
            'gambar.*' => 'image|mimes:jpg,jpeg,png,webp|max:1900',
            'warna' => 'nullable|string|max:30',
        ]);

        $data = ! empty($d['warna']) ? ['warna' => $d['warna']] : [];
        $r = $unggah->kirim('/admin/produk/'.$id.'/galeri', $data, $request->file('gambar'));

        if ($r['status'] !== 201) {
            return redirect()->route('admin.produk.ubah', $id)->with('galat', ApiClient::pesanGalat($r));
        }

        return redirect()->route('admin.produk.ubah', $id)->with('ok', 'Foto ditambahkan.');
    }

    public function hapus(string $id, string $gid, AdminApi $api)
    {
        $r = $api->panggil('stok', 'DELETE', '/admin/produk/'.$id.'/galeri/'.$gid);

        return redirect()->route('admin.produk.ubah', $id)->with(
            $r['status'] === 200 ? 'ok' : 'galat',
            $r['status'] === 200 ? 'Foto dihapus.' : ApiClient::pesanGalat($r)
        );
    }

    public function pindah(Request $request, string $id, string $gid, AdminApi $api)
    {
        $d = $request->validate(['arah' => 'required|in:awal,naik,turun']);
        $r = $api->panggil('stok', 'POST', '/admin/produk/'.$id.'/galeri/'.$gid.'/pindah', ['arah' => $d['arah']]);

        return redirect()->route('admin.produk.ubah', $id)->with(
            $r['status'] === 200 ? 'ok' : 'galat',
            $r['status'] === 200 ? 'Urutan foto diperbarui.' : ApiClient::pesanGalat($r)
        );
    }
}
