<?php

namespace App\Http\Controllers;

use App\Services\AdminApi;
use App\Services\ApiClient;
use Illuminate\Http\Request;

class AdminPesananController extends Controller
{
    private const ALUR = [
        'menunggu_pembayaran' => ['dibayar', 'dibatalkan'],
        'dibayar' => ['diproses', 'dibatalkan'],
        'diproses' => ['dikirim', 'dibatalkan'],
        'dikirim' => ['selesai'],
    ];

    public function index(AdminApi $api)
    {
        $r = $api->panggil('pesanan', 'GET', '/toko/admin/pesanan');
        $ok = $r['status'] === 200;

        return view('admin.pesanan', [
            'pesanan' => $ok ? ($r['data']['data'] ?? []) : [],
            'galat' => $ok ? null : ApiClient::pesanGalat($r),
            'alur' => self::ALUR,
        ]);
    }

    public function status(Request $request, string $id, AdminApi $api)
    {
        $d = $request->validate(['status' => 'required|string|max:30', 'catatan' => 'nullable|string|max:200', 'resi' => 'nullable|string|max:40']);
        $r = $api->panggil('pesanan', 'PATCH', '/toko/admin/pesanan/'.$id.'/status', array_filter($d, fn ($v) => $v !== null));

        if ($r['status'] !== 200) {
            return back()->with('galat', ApiClient::pesanGalat($r));
        }

        return back()->with('ok', 'Status pesanan diperbarui.');
    }
}
