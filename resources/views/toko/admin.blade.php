@extends('layout')
@section('judul','Admin Katalog')
@section('isi')
<h1>Admin Katalog</h1><p><a href="/admin/ongkos-kirim">Ongkos kirim</a> · <a href="/toko">Lihat toko</a> · <a href="/transaksi">Transaksi lama</a></p>
<div class="kartu"><h2>Kategori</h2><form method="post" action="/admin/katalog/kategori">@csrf<label>Nama<input required name="nama"></label><button>Tambah kategori</button></form><p>{{ implode(', ',array_column($data['kategori'],'nama')) }}</p></div>
@foreach(array_merge([['id'=>null,'nama'=>'','kategori_id'=>null,'deskripsi'=>'','gambar'=>'','harga_diskon'=>null,'berat_gram'=>250,'aktif'=>true]],$data['produk']) as $p)
<div class="kartu"><h2>{{ $p['id']?$p['nama']:'Tambah produk' }}</h2><form method="post" action="{{ $p['id']?'/admin/katalog/edit/'.$p['id']:'/admin/katalog/produk' }}">@csrf<label>Nama<input required name="nama" value="{{ $p['nama'] }}"></label><label>Kategori<select name="kategori_id"><option value="">Tanpa kategori</option>@foreach($data['kategori'] as $k)<option value="{{ $k['id'] }}" @selected($p['kategori_id']===$k['id'])>{{ $k['nama'] }}</option>@endforeach</select></label><label>Deskripsi<textarea name="deskripsi">{{ $p['deskripsi'] }}</textarea></label><label>URL gambar<input type="url" name="gambar" value="{{ $p['gambar'] }}"></label><label>Harga diskon (kosong jika tidak ada)<input type="number" min="1" name="harga_diskon" value="{{ $p['harga_diskon'] }}"></label><label>Berat gram<input type="number" name="berat_gram" min="1" required value="{{ $p['berat_gram'] }}"></label><label><input type="checkbox" name="aktif" value="1" @checked($p['aktif'])> Aktif</label><button>Simpan produk</button></form>
@if($p['id'])<h3>Varian Produk</h3>@foreach($data['varian'] as $v)@if($v['produk_id']===$p['id'])<p>{{ $v['ukuran'] }} / {{ $v['warna'] }} — {{ $v['barang_id'] }}</p>@endif @endforeach<form method="post" action="/admin/katalog/varian/{{ $p['id'] }}">@csrf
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
<button>Tambah varian</button></form><form method="post" action="/admin/katalog/hapus/{{ $p['id'] }}" onsubmit="return confirm('Hapus katalog produk? Barang stok tetap ada.')">@csrf<button>Hapus produk</button></form>@endif</div>
@endforeach
<div class="kartu"><h2>Pengaturan dan konten</h2><form method="post" action="/admin/katalog/konten">@csrf @foreach(['brand'=>'Brand','wa'=>'Nomor WhatsApp (628...)','hero'=>'Hero','promo'=>'Banner teks promo','flash_sale'=>'Akhir flash sale (ISO 8601, +07:00)','tentang'=>'Tentang Kami','cara_belanja'=>'Cara Belanja'] as $k=>$label)<label>{{ $label }}<textarea name="{{ $k }}" rows="3">{{ $data['konten'][$k]??'' }}</textarea></label>@endforeach<button>Simpan konten</button></form></div>
@endsection
