<?php
namespace App\Http\Controllers;
use App\Services\ApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
class TransferController extends Controller {
 private function id():string {$id=session('checkout_hasil.id');abort_unless(is_string($id)&&Str::isUuid($id),404,'Buka checkout terlebih dahulu.');return $id;}
 private function internal(string $method,string $id,array $data=[]):array {$key=config('checkout.key');abort_unless(is_string($key)&&strlen($key)>=32,503);try{$h=Http::acceptJson()->withHeaders(['X-Checkout-Key'=>$key])->timeout(15);$url=rtrim(config('auctora.layanan.pembayaran'),'/').'/internal/transfer/'.$id;$r=$method==='GET'?$h->get($url):$h->post($url,$data);return ['status'=>$r->status(),'data'=>$r->json()??[]];}catch(\Illuminate\Http\Client\ConnectionException $e){return ['status'=>503,'data'=>['detail'=>'Layanan pembayaran tidak dapat dihubungi.']];}}
 public function index(ApiClient $api){$r=$this->internal('GET',$this->id());abort_unless($r['status']===200,$r['status']===404?404:503);$bank=$api->panggil('pembayaran','GET','/rekening-bank',[],false);$konten=$api->panggil('stok','GET','/katalog/konten',[],false);return view('toko.transfer',['pesanan'=>$r['data']['pesanan'],'bayar'=>$r['data']['pembayaran'],'bank'=>$bank['data']['data']??[],'konten'=>$konten['data']['data']??[]]);}
 public function pilih(Request $r){$d=$r->validate(['rekening_id'=>'required|uuid']);$res=$this->internal('POST',$this->id(),$d);return redirect('/toko/pembayaran')->with($res['status']<300?'sukses':'galat',$res['status']<300?'Instruksi transfer dibuat.':ApiClient::pesanGalat($res));}
 public function admin(ApiClient $api){$r=$api->panggil('pembayaran','GET','/admin/rekening-bank');abort_unless($r['status']===200,503);return view('toko.rekening',['bank'=>$r['data']['data']]);}
 public function simpan(Request $r,ApiClient $api,?string $id=null){$d=$r->only('nama_bank','nomor_rekening','atas_nama');$d['aktif']=$r->boolean('aktif');$res=$api->panggil('pembayaran',$id?'PATCH':'POST','/admin/rekening-bank'.($id?'/'.$id:''),$d);return back()->with($res['status']<300?'sukses':'galat',$res['status']<300?'Rekening disimpan.':ApiClient::pesanGalat($res));}
 public function nonaktif(ApiClient $api,string $id){$res=$api->panggil('pembayaran','DELETE','/admin/rekening-bank/'.$id);return back()->with($res['status']<300?'sukses':'galat',$res['status']<300?'Rekening dinonaktifkan.':ApiClient::pesanGalat($res));}
 public function buatAdmin(Request $r,ApiClient $api,string $id){$d=$r->validate(['rekening_id'=>'required|uuid']);$res=$api->panggil('pembayaran','POST','/admin/transfer/'.$id,$d);return back()->with($res['status']<300?'sukses':'galat',$res['status']<300?'Instruksi transfer tercatat. Pastikan dana masuk sebelum konfirmasi.':ApiClient::pesanGalat($res));}

 public function batal(Request $r,ApiClient $api,string $id){$r->validate(['dana_belum_masuk'=>'required|accepted']);$res=$api->panggil('pembayaran','POST','/admin/transfer/'.$id.'/batal',['dana_belum_masuk'=>true]);return back()->with($res['status']<300?'sukses':'galat',$res['status']<300?'Pesanan dibatalkan; alokasi stok sudah dilepas.':ApiClient::pesanGalat($res));}
}
