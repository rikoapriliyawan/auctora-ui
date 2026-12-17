@extends('layout')
@section('judul','Admin Katalog')
@section('isi')
<h1>Admin Katalog</h1><p><a href="/admin/ongkos-kirim">Ongkos kirim</a> · <a href="/toko">Lihat toko</a> · <a href="/transaksi">Transaksi lama</a></p>
<div class="kartu"><h2>Kategori</h2>
@foreach(array_merge([['id'=>null,'nama'=>'','gambar'=>null]],$data['kategori']) as $k)
<form method="post" enctype="multipart/form-data" action="{{ $k['id']?'/admin/katalog/kategori-edit/'.$k['id']:'/admin/katalog/kategori' }}">@csrf
@if($k['gambar'])<img src="{{ $k['gambar'] }}" alt="" width="80">@endif
<label>Nama kategori<input required name="nama" value="{{ $k['nama'] }}"></label><label>Gambar<input type="file" name="file_gambar" accept="image/jpeg,image/png,image/webp"></label><button>{{ $k['id']?'Simpan kategori':'Tambah kategori' }}</button></form>
@if($k['id'])<form method="post" action="/admin/katalog/kategori-hapus/{{ $k['id'] }}" onsubmit="return confirm('Hapus kategori kosong?')">@csrf<button>Hapus kategori</button></form>@endif<hr>
@endforeach</div>
@foreach(array_merge([['id'=>null,'nama'=>'','kategori_id'=>null,'deskripsi'=>'','gambar'=>'','harga_diskon'=>null,'berat_gram'=>250,'aktif'=>true]],$data['produk']) as $p)
<div class="kartu"><h2>{{ $p['id']?$p['nama']:'Tambah produk' }}</h2><form method="post" enctype="multipart/form-data" action="{{ $p['id']?'/admin/katalog/edit/'.$p['id']:'/admin/katalog/produk' }}">@csrf<label>Nama<input required name="nama" value="{{ $p['nama'] }}"></label><label>Kategori<select name="kategori_id"><option value="">Tanpa kategori</option>@foreach($data['kategori'] as $k)<option value="{{ $k['id'] }}" @selected($p['kategori_id']===$k['id'])>{{ $k['nama'] }}</option>@endforeach</select></label><label>Deskripsi<textarea name="deskripsi">{{ $p['deskripsi'] }}</textarea></label>@if($p['gambar'])<img src="{{ $p['gambar'] }}" alt="" width="100"><input type="hidden" name="gambar_lama" value="1">@endif<label>URL gambar alternatif<input type="url" name="gambar" value="{{ str_starts_with($p['gambar']??'','/toko/gambar/')?'':$p['gambar'] }}"></label><label>Upload gambar (maks 2 MB)<input type="file" name="file_gambar" accept="image/jpeg,image/png,image/webp"></label><label>Harga diskon (kosong jika tidak ada)<input type="number" min="1" name="harga_diskon" value="{{ $p['harga_diskon'] }}"></label><label>Berat gram<input type="number" name="berat_gram" min="1" required value="{{ $p['berat_gram'] }}"></label><label><input type="checkbox" name="aktif" value="1" @checked($p['aktif'])> Aktif</label><button>Simpan produk</button></form>
@if($p['id'])<h3>Varian Produk</h3>
@php($barang = collect($data['barang'])->keyBy('id'))
@php($varian = collect($data['varian'])->where('produk_id',$p['id']))
<p>Total stok varian aktif dan mandiri: {{ $varian->filter(fn($v)=>$v['aktif']&&$v['mandiri'])->sum(fn($v)=>$barang->get($v['barang_id'])['stok']??0) }} pcs</p>
@foreach($varian as $v)
@php($b = $barang->get($v['barang_id']))
@if($b)
<div style="border:1px solid #ddd;padding:12px;margin:12px 0;border-radius:8px">
<strong>{{ $v['ukuran'] }} / {{ $v['warna'] }}</strong> · {{ $b['nama'] }} · {{ $b['stok'] }} pcs
@if($v['mandiri'])
<form method="post" action="/admin/katalog/varian-edit/{{ $v['id'] }}">@csrf
<input type="hidden" name="stok_sebelum" value="{{ $b['stok'] }}">
<label>Harga normal<input type="number" name="harga" min="1" max="100000000" required value="{{ $b['harga'] }}"></label>
<label>Stok tersedia<input type="number" name="stok" min="0" max="1000000" required value="{{ $b['stok'] }}"></label>
<label>Kode warna<input type="color" name="kode_warna" value="{{ $v['kode_warna'] }}"></label>
<label><input type="checkbox" name="aktif" value="1" @checked($v['aktif'])> Aktif di toko online</label><button>Simpan varian</button></form>
@else
<p>Varian lama: ditahan dari checkout. Jangan salin stok. Pindahkan hanya jumlah yang sudah dihitung secara fisik; pastikan tidak ada transaksi POS tertunda.</p>
<form method="post" action="/admin/katalog/rekonsiliasi/{{ $v['id'] }}" onsubmit="return confirm('Pindahkan stok ke SKU baru?')">@csrf
<input type="hidden" name="stok_sebelum" value="{{ $b['stok'] }}">
<label>Jumlah dipindahkan<input type="number" name="jumlah" min="0" max="{{ $b['stok'] }}" required></label>
<label><input type="checkbox" name="konfirmasi" value="1" required> Persediaan fisik sudah diperiksa dan tidak ada transaksi tertunda.</label><button>Rekonsiliasi varian lama</button></form>
@endif</div>@endif
@endforeach
<form method="post" action="/admin/katalog/varian/{{ $p['id'] }}">@csrf
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;margin:15px 0;">

<label>Ukuran
<select name="ukuran" required
style="display:block;width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;">
<option value="">Pilih ukuran</option>
<option value="XS">XS</option>
<option value="S">S</option>
<option value="M">M</option>
<option value="L">L</option>
<option value="XL">XL</option>
<option value="XXL">XXL</option>
<option value="XXXL">XXXL</option>
<option value="ALL SIZE">All Size</option>
</select>
</label>

<label>Warna
<input name="warna" maxlength="50"
placeholder="Contoh: Hitam" required>
</label>

<label>Kode warna<input type="color" name="kode_warna" value="#222222"></label>
<label>Harga normal (Rp)
<input type="number" name="harga"
min="1" max="100000000"
placeholder="150000" required>
</label>

<label>Stok awal
<input type="number" name="stok"
min="0" max="1000000"
value="0" required>
</label>

</div>

<p style="font-size:13px;color:#64748b;">
Setiap varian otomatis memiliki UUID barang dan stok sendiri.
</p>
<button>Tambah varian</button></form><form method="post" action="/admin/katalog/hapus/{{ $p['id'] }}" onsubmit="return confirm('Nonaktifkan produk dari toko online?')">@csrf<button>Nonaktifkan produk</button></form>@endif</div>
@endforeach
<div class="kartu"><h2>Pengaturan dan konten</h2><form method="post" action="/admin/katalog/konten">@csrf @foreach(['brand'=>'Brand','wa'=>'Nomor WhatsApp (628...)','hero'=>'Hero','promo'=>'Banner teks promo','flash_sale'=>'Akhir flash sale (ISO 8601, +07:00)','tentang'=>'Tentang Kami','cara_belanja'=>'Cara Belanja'] as $k=>$label)<label>{{ $label }}<textarea name="{{ $k }}" rows="3">{{ $data['konten'][$k]??'' }}</textarea></label>@endforeach<button>Simpan konten</button></form></div>
@endsection
