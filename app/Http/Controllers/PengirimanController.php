<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class PengirimanController extends Controller
{
    private function konten(ApiClient $api): array
    {
        $r=$api->panggil('stok','GET','/katalog/konten',[],false);
        return $r['status']===200 ? ($r['data']['data']??[]) : [];
    }

    private function halamanLacak(ApiClient $api,array $data=[])
    {
        return response()->view('toko.lacak',$data+['konten'=>$this->konten($api),'hasil'=>null,'pesan'=>null,'id'=>''])->header('Cache-Control','no-store');
    }

    public function form(Request $r,ApiClient $api)
    {
        // ID dari link hanya untuk mengisi form; tidak dipakai untuk mengambil status.
        $id=$r->query('id');
        return $this->halamanLacak($api,['id'=>is_string($id)&&\Illuminate\Support\Str::isUuid($id)?$id:'']);
    }

    public function lacak(Request $r,ApiClient $api)
    {
        $d=$r->validate(['id'=>'required|uuid','nomor_wa'=>'required|regex:/^[0-9]{8,16}$/']);
        $key=config('checkout.key');
        abort_unless(is_string($key)&&strlen($key)>=32,503,'Konfigurasi pelacakan belum tersedia.');
        try {
            $res=Http::acceptJson()->timeout(8)->withHeaders(['X-Checkout-Key'=>$key])
                ->post(rtrim(config('auctora.layanan.pesanan'),'/').'/internal/lacak-pesanan',$d);
        } catch (ConnectionException $e) {
            return $this->halamanLacak($api,['id'=>$d['id'],'pesan'=>'Layanan pesanan tidak tersedia. Silakan coba kembali.']);
        }
        if ($res->status()===200) return $this->halamanLacak($api,['id'=>$d['id'],'hasil'=>$res->json()]);
        return $this->halamanLacak($api,['id'=>$d['id'],'pesan'=>$res->status()===404?'Pesanan tidak ditemukan. Periksa kembali ID dan nomor WhatsApp.':'Pelacakan belum tersedia. Silakan coba kembali.']);
    }

    public function index(Request $r,ApiClient $api)
    {
        $d=$r->validate(['status'=>'nullable|in:menunggu_pembayaran,dibayar,diproses,dikemas,dikirim,selesai,dibatalkan','page'=>'nullable|integer|min:1|max:10000']);
        $res=$api->panggil('pesanan','GET','/admin/pengiriman',array_filter($d));
        abort_unless($res['status']===200,503,ApiClient::pesanGalat($res));
        return view('admin.pengiriman',['hasil'=>$res['data'],'filter'=>$d['status']??'']);
    }

    public function show(string $id,ApiClient $api)
    {
        $res=$api->panggil('pesanan','GET','/admin/pengiriman/'.$id);
        if ($res['status']!==200) return redirect()->route('pengiriman.index')->with('galat',ApiClient::pesanGalat($res));
        return view('admin.pengiriman-detail',$res['data']);
    }

    public function update(Request $r,string $id,ApiClient $api)
    {
        $d=$r->validate(['status'=>'required|in:diproses,dikemas,dikirim,selesai','nomor_resi'=>'nullable|string|max:100|required_if:status,dikirim']);
        $res=$api->panggil('pesanan','PATCH','/admin/pengiriman/'.$id,$d);
        return redirect()->route('pengiriman.show',$id)->with($res['status']===200?'sukses':'galat',$res['status']===200?'Status pengiriman diperbarui.':ApiClient::pesanGalat($res));
    }
}
