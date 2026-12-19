@extends('toko._layout')
@section('judul', 'Katalog')
@section('isi')
@php
  $aktif = collect($kategori)->firstWhere('slug', request('kategori'));
  $gambarHero = $produk[0]['gambar'] ?? null;
@endphp

@if($beranda && ! $galat)
<section class="hero">
  <div class="teks">
    <h2>Koleksi pilihan Auctora</h2>
    <p>Pakaian yang dipamerkan di TikTok LIVE, kini bisa dibeli kapan saja. Pilih ukuran dan warna, lalu bayar dengan aman.</p>
    <a class="utama" href="#produk">Belanja Sekarang</a>
  </div>
  <div class="img" @if($gambarHero) style="background-image:url('{{ $gambarHero }}')" @endif></div>
</section>

@if(count($kategori) > 0)
<div class="seksi"><h2>Belanja per kategori</h2></div>
<div class="koleksi">
  @foreach($kategori as $k)
  <a class="kk" href="{{ route('toko', ['kategori' => $k['slug']]) }}" @if(! empty($k['gambar'])) style="background-image:url('{{ $k['gambar'] }}')" @endif>{{ $k['nama'] }}</a>
  @endforeach
</div>
@endif
@endif

<div class="seksi" id="produk">
  <h2>{{ $aktif['nama'] ?? (request('q') ? 'Hasil untuk "'.request('q').'"' : 'Semua Produk') }}</h2>
  <span class="kecil" style="color:var(--muted)">{{ count($produk) }} produk</span>
</div>

<div class="chips">
  <a class="chip {{ request('kategori') ? '' : 'on' }}" href="{{ route('toko', array_filter(['q' => request('q')])) }}">Semua</a>
  @foreach($kategori as $k)
    <a class="chip {{ request('kategori') === $k['slug'] ? 'on' : '' }}"
       href="{{ route('toko', array_filter(['kategori' => $k['slug'], 'q' => request('q')])) }}">{{ $k['nama'] }}</a>
  @endforeach
</div>

@if($galat)
  <div class="galat">{{ $galat }}</div>
@elseif(count($produk) === 0)
  <div class="kosong">Produk tidak ditemukan.</div>
@else
  <div class="grid">
    @foreach($produk as $p)
      @include('toko._kartu')
    @endforeach
  </div>
@endif
@endsection
