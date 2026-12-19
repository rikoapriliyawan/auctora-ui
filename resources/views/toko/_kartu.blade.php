@php
  $g2 = $p['galeri'][1]['url'] ?? null;
  $pers = (! empty($p['harga_diskon']) && $p['harga'] > 0) ? (int) round((1 - $p['harga_efektif'] / $p['harga']) * 100) : 0;
  $varian = collect($p['varian'] ?? []);
  $habis = $varian->count() > 0 && $varian->sum('stok') < 1;
@endphp
<a class="pk" href="{{ route('produk', $p['id']) }}">
  <div class="gbr">
    @if($habis)<span class="tag habis">Habis</span>@elseif($pers > 0)<span class="tag">Hemat {{ $pers }}%</span>@endif
    @if(! empty($p['gambar']))
    <img src="{{ $p['gambar'] }}" alt="{{ $p['nama'] }}" loading="lazy">
    @else
    <span class="huruf">{{ mb_substr($p['nama'], 0, 1) }}</span>
    @endif
    @if($g2)<img class="h" src="{{ $g2 }}" alt="" loading="lazy">@endif
  </div>
  <span class="kat">{{ $p['kategori']['nama'] ?? '' }}</span>
  <span class="nama">{{ $p['nama'] }}</span>
  <span class="harga">Rp {{ number_format($p['harga_efektif'], 0, ',', '.') }}@if(! empty($p['harga_diskon']))<span class="coret">Rp {{ number_format($p['harga'], 0, ',', '.') }}</span>@endif</span>
  <span class="dots">
    @foreach($varian->unique('warna')->take(8) as $w)
    <i style="background:{{ $w['kode_warna'] }}" title="{{ $w['warna'] }}"></i>
    @endforeach
  </span>
</a>
