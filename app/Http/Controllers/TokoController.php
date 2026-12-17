<?php
namespace App\Http\Controllers;
use App\Services\ApiClient;
use Illuminate\Http\Request;
class TokoController extends Controller {
 private function data(ApiClient $api,string $path,array $query=[]):array{$r=$api->panggil('stok','GET',$path,$query,false);abort_unless($r['status']===200,503,'Katalog tidak tersedia.');return $r['data']['data']??[];}
 public function index(Request $r,ApiClient $api){$q=$r->validate(['q'=>'nullable|string|max:100','kategori'=>'nullable|uuid']);return view('toko.index',['produk'=>$this->data($api,'/katalog',$q),'kategori'=>$this->data($api,'/katalog/kategori'),'konten'=>$this->data($api,'/katalog/konten')]);}
 private function keranjang(ApiClient $api):array{$produk=$this->data($api,'/katalog');$varian=[];foreach($produk as $p)foreach($p['varian'] as $v)$varian[$v['id']]=$v+['nama'=>$p['nama']];$hasil=[];foreach(session('cart_toko',[]) as $id=>$qty)if(isset($varian[$id]))$hasil[]=$varian[$id]+['jumlah'=>$qty,'subtotal'=>$qty*$varian[$id]['harga_jual']];return $hasil;}
 public function cart(ApiClient $api){return response()->json(['data'=>$this->keranjang($api)]);}
 public function ubah(Request $r,ApiClient $api){$d=$r->validate(['id'=>'required|uuid','jumlah'=>'required|integer|min:0|max:100','tambah'=>'sometimes|boolean']);$cart=session('cart_toko',[]);$id=$d['id'];$qty=$d['jumlah']+(($d['tambah']??false)?($cart[$id]??0):0);if($qty===0){unset($cart[$id]);}else{$v=null;foreach($this->data($api,'/katalog') as $p)foreach($p['varian'] as $i)if($i['id']===$id)$v=$i;if(!$v||$qty>$v['stok']||$qty>100)return response()->json(['message'=>'Stok tidak mencukupi.'],422);$cart[$id]=$qty;}session(['cart_toko'=>$cart]);return $this->cart($api);}
 public function halaman(ApiClient $api,string $slug){abort_unless(in_array($slug,['tentang','cara_belanja']),404);return view('toko.halaman',['slug'=>$slug,'konten'=>$this->data($api,'/katalog/konten')]);}
 public function admin(ApiClient $api){$r=$api->panggil('stok','GET','/admin/katalog');abort_unless($r['status']===200,503);return view('toko.admin',['data'=>$r['data']['data']]);}
 public function gambar(string $id){
  try{$res=\Illuminate\Support\Facades\Http::timeout(8)->get(rtrim(config('auctora.layanan.stok'),'/').'/katalog/gambar/'.$id);}catch(\Illuminate\Http\Client\ConnectionException $e){abort(503);}
  abort_unless($res->successful()&&in_array($res->header('Content-Type'),['image/jpeg','image/png','image/webp'],true),404);
  return response($res->body(),200,['Content-Type'=>$res->header('Content-Type'),'X-Content-Type-Options'=>'nosniff','Cache-Control'=>'public, max-age=86400']);
 }
 public function simpan(Request $r,ApiClient $api,string $aksi,?string $id=null){
  $path=match($aksi){'kategori'=>'/kategori','kategori-edit','kategori-hapus'=>'/kategori/'.$id,'produk'=>'/produk','edit','hapus'=>'/produk/'.$id,'varian'=>'/produk/'.$id.'/varian','varian-edit'=>'/varian/'.$id,'rekonsiliasi'=>'/varian/'.$id.'/rekonsiliasi','konten'=>'/konten',default=>abort(404)};
  $method=match($aksi){'edit','kategori-edit','varian-edit'=>'PATCH','hapus','kategori-hapus'=>'DELETE',default=>'POST'};
  $r->validate(['file_gambar'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
  $d=$r->except('_token','file_gambar','gambar_lama');if($aksi==='konten'){ $r->validate(['tentang_html'=>'nullable|string|max:10000','cara_belanja_html'=>'nullable|string|max:10000']); foreach(['tentang_html','cara_belanja_html'] as $k)if(array_key_exists($k,$d))$d[$k]=\App\Support\KontenHtml::aman($d[$k]); }if(in_array($aksi,['produk','edit','varian-edit']))$d['aktif']=$r->boolean('aktif');
  if($r->hasFile('file_gambar')){$upload=$api->panggil('stok','POST','/admin/katalog/gambar',['isi'=>base64_encode(file_get_contents($r->file('file_gambar')->getRealPath()))]);if($upload['status']!==201)return back()->with('galat',ApiClient::pesanGalat($upload));if($aksi==='konten')$d['banner_gambar']='/toko/gambar/'.$upload['data']['id'];else $d['gambar_id']=$upload['data']['id'];}
  if($aksi==='konten' && $r->boolean('hapus_banner') && !$r->hasFile('file_gambar'))$d['banner_gambar']=null;unset($d['hapus_banner']);
  if(($d['gambar']??null)===null&&$r->filled('gambar_lama'))unset($d['gambar']);
  $hasil=$api->panggil('stok',$method,'/admin/katalog'.$path,$d);return back()->with($hasil['status']<300?'sukses':'galat',$hasil['status']<300?'Perubahan disimpan.':ApiClient::pesanGalat($hasil));
 }
}
