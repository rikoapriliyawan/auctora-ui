@extends('admin._layout')
@section('judul', 'Kategori')
@section('isi')
<div class="kepala"><h1>Kategori</h1></div>
@if(! empty($galat))
<div class="bad">{{ $galat }}</div>
@endif

<form method="POST" action="{{ route('admin.kategori.simpan') }}" enctype="multipart/form-data" class="panel inline">
  @csrf
  <div><label class="fl" for="k-nama">Nama kategori baru</label><input class="in" id="k-nama" name="nama" maxlength="80" required value="{{ old('nama') }}"></div>
  <div><label class="fl" for="k-gambar">Gambar (opsional)</label><input class="in" type="file" id="k-gambar" name="gambar" accept="image/jpeg,image/png,image/webp"></div>
  <button type="submit" class="btn">Tambah</button>
</form>

<div class="tbl"><table>
<thead><tr><th></th><th>Nama</th><th>Slug</th><th>Produk</th><th></th></tr></thead>
<tbody>
@forelse($kategori as $k)
<tr>
  <td>
    @if(! empty($k['gambar']))
    <img class="thumb" src="{{ $k['gambar'] }}" alt="">
    @else
    <span class="thumb">{{ mb_substr($k['nama'], 0, 1) }}</span>
    @endif
  </td>
  <td>
    <details>
      <summary><b>{{ $k['nama'] }}</b> <span class="kecil">ubah</span></summary>
      <form method="POST" action="{{ route('admin.kategori.perbarui', $k['id']) }}" enctype="multipart/form-data" style="margin-top:8px">
        @csrf
        <input class="in" name="nama" maxlength="80" required value="{{ $k['nama'] }}">
        <input class="in" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" style="margin-top:6px">
        @if(! empty($k['gambar']))
        <label class="kecil"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar saat ini</label><br>
        @endif
        <button type="submit" class="btn" style="margin-top:6px">Simpan</button>
      </form>
    </details>
  </td>
  <td class="kecil">{{ $k['slug'] }}</td>
  <td>{{ $k['jumlah_produk'] }}</td>
  <td>
    <form method="POST" action="{{ route('admin.kategori.hapus', $k['id']) }}" onsubmit="return confirm('Hapus kategori ini? Produknya menjadi tanpa kategori.')">
      @csrf @method('DELETE')
      <button type="submit" class="link bad">Hapus</button>
    </form>
  </td>
</tr>
@empty
<tr><td colspan="5" class="kosong">Belum ada kategori.</td></tr>
@endforelse
</tbody></table></div>
@endsection
