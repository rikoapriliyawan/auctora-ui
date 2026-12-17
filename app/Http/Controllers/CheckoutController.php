<?php
namespace App\Http\Controllers;
use App\Services\ApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
class CheckoutController extends Controller {
 public function index(ApiClient $api){$r=$api->panggil('pesanan','GET','/ongkos-kirim',[],false);abort_unless($r['status']===200,503);$k=$api->panggil('stok','GET','/katalog/konten',[],false);$cart=session('cart_toko',[]);$catalog=$api->panggil('stok','GET','/katalog',[],false);abort_unless($catalog['status']===200,503);$items=[];foreach($catalog['data']['data'] as $p)foreach($p['varian'] as $v)if(isset($cart[$v['id']]))$items[]=$v+['nama'=>$p['nama'],'jumlah'=>$cart[$v['id']],'berat_gram'=>$p['berat_gram']];return view('toko.checkout',['tarif'=>$r['data']['data'],'konten'=>$k['data']['data']??[],'items'=>$items,'pending'=>session('checkout_pending')]);}
 public function store(Request $r){$pending=session('checkout_pending');if(!$pending){$d=$r->validate(['nama_pelanggan'=>'required|string|max:100','nomor_wa'=>'required|regex:/^[0-9]{8,16}$/','alamat'=>'required|string|max:1000','tarif_id'=>'required|uuid']);$cart=session('cart_toko',[]);if(!$cart)return back()->withErrors(['checkout'=>'Keranjang kosong.']);$d['id']=(string)Str::uuid();$d['item']=[];foreach($cart as $id=>$qty)$d['item'][]=['id'=>$id,'jumlah'=>$qty];$pending=$d;session(['checkout_pending'=>$pending]);session()->save();}
 $key=config('checkout.key');abort_unless(is_string($key)&&strlen($key)>=32,503,'Kunci checkout belum dikonfigurasi.');try{$res=Http::acceptJson()->withHeaders(['X-Checkout-Key'=>$key])->timeout(20)->post(rtrim(config('auctora.layanan.pesanan'),'/').'/internal/checkout',$pending);}catch(\Illuminate\Http\Client\ConnectionException $e){return back()->withErrors(['checkout'=>'Koneksi terputus. Klik ulang checkout dengan data yang sama.']);}
 if(!$res->successful()){if($res->status()===409||$res->status()===422)session()->forget('checkout_pending');return back()->withErrors(['checkout'=>$res->json('detail')??'Checkout belum berhasil. Coba lagi.']);}session(['checkout_hasil'=>$res->json()]);session()->forget(['cart_toko','checkout_pending']);return redirect('/toko/checkout/selesai');}
 public function selesai(){abort_unless(session('checkout_hasil'),404);return view('toko.checkout-selesai',['hasil'=>session('checkout_hasil'),'konten'=>[]]);}
 public function admin(ApiClient $api){$r=$api->panggil('pesanan','GET','/admin/ongkos-kirim');abort_unless($r['status']===200,503);return view('toko.ongkir',['tarif'=>$r['data']['data']]);}
 public function simpan(Request $r,ApiClient $api,?string $id=null){$d=$r->only('kota','kurir','tarif_per_kg');$d['aktif']=$r->boolean('aktif');$res=$api->panggil('pesanan',$id?'PATCH':'POST','/admin/ongkos-kirim'.($id?'/'.$id:''),$d);return back()->with($res['status']<300?'sukses':'galat',$res['status']<300?'Tarif disimpan.':ApiClient::pesanGalat($res));}
 public function hapus(ApiClient $api,string $id){$res=$api->panggil('pesanan','DELETE','/admin/ongkos-kirim/'.$id);return back()->with($res['status']<300?'sukses':'galat',$res['status']<300?'Tarif dihapus.':ApiClient::pesanGalat($res));}
}
