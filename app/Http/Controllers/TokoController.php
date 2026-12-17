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
 public function simpan(Request $r,ApiClient $api,string $aksi,?string $id=null){$path=match($aksi){'kategori'=>'/kategori','produk'=>'/produk','edit'=>'/produk/'.$id,'hapus'=>'/produk/'.$id,'varian'=>'/produk/'.$id.'/varian','konten'=>'/konten',default=>abort(404)};$method=match($aksi){'edit'=>'PATCH','hapus'=>'DELETE',default=>'POST'};$d=$r->except('_token');if(in_array($aksi,['produk','edit']))$d['aktif']=$r->boolean('aktif');$hasil=$api->panggil('stok',$method,'/admin/katalog'.$path,$d);return back()->with($hasil['status']<300?'sukses':'galat',$hasil['status']<300?'Perubahan disimpan.':ApiClient::pesanGalat($hasil));}
}
