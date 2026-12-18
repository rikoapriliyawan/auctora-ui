@extends('admin._layout')
@section('judul', 'Produk')
@section('isi')
<div class="kepala"><h1>Produk</h1><a class="btn" href="{{ route('admin.produk.baru') }}">+ Produk Baru</a></div>
@if(! empty($galat))
<div class="bad">{{ $galat }}</div>
@endif
<div class="tbl"><table>
<thead><tr><th></th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
<tbody>
@forelse($produk as $p)
<tr>
  <td>
    @if(! empty($p['gambar']))
    <img class="thumb" src="{{ $p['gambar'] }}" alt="">
    @else
    <span class="thumb">{{ mb_substr($p['nama'], 0, 1) }}</span>
    @endif
  </td>
  <td><b>{{ $p['nama'] }}</b><div class="kecil">{{ count($p['varian']) }} varian · {{ $p['berat_gram'] }} g</div></td>
  <td>{{ $p['kategori']['nama'] ?? '-' }}</td>
  <td>Rp {{ number_format($p['harga_diskon'] ?? $p['harga'], 0, ',', '.') }}
    @if($p['harga_diskon'])
    <div class="kecil"><s>Rp {{ number_format($p['harga'], 0, ',', '.') }}</s></div>
    @endif
  </td>
  <td>{{ $p['total_stok'] }}</td>
  <td><span class="pil {{ $p['aktif'] ? '' : 'off' }}">{{ $p['aktif'] ? 'Aktif' : 'Nonaktif' }}</span></td>
  <td style="white-space:nowrap">
    <a class="link" href="{{ route('admin.produk.ubah', $p['id']) }}">Ubah</a>
    <form method="POST" action="{{ route('admin.produk.hapus', $p['id']) }}" style="display:inline" onsubmit="return confirm('Hapus produk ini beserta semua variannya?')">
      @csrf @method('DELETE')
      <button type="submit" class="link bad">Hapus</button>
    </form>
  </td>
</tr>
@empty
<tr><td colspan="7" class="kosong">Belum ada produk.</td></tr>
@endforelse
</tbody></table></div>
@endsection
