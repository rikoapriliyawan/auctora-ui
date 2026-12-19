@extends('admin._layout')
@section('judul', 'Dasbor')
@section('isi')
@php
  $label = ['menunggu_pembayaran' => 'Menunggu pembayaran', 'dibayar' => 'Pembayaran diterima', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
@endphp
<div class="kepala"><h1>Dasbor</h1></div>
@if($galat)
<div class="bad">{{ $galat }}</div>
@endif
<div class="baris3">
  <div class="panel"><div class="kecil">Pesanan hari ini</div><h1>{{ $jumlahHariIni }}</h1></div>
  <div class="panel"><div class="kecil">Omzet hari ini (sudah dibayar)</div><h1>Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</h1></div>
  <div class="panel"><div class="kecil">Menunggu pembayaran</div><h1>{{ $menunggu }}</h1></div>
</div>
<div class="panel"><div class="kecil">Total omzet pesanan yang sudah dibayar</div><h1>Rp {{ number_format($omzetTotal, 0, ',', '.') }}</h1>
  <div class="kecil">Dihitung dari {{ $jumlahPesanan }} pesanan terbaru (maksimal 100).</div></div>

<div class="baris2">
  <div class="panel">
    <b>Pesanan per status</b>
    @forelse($perStatus as $s => $n)
    <div class="rb"><span>{{ $label[$s] ?? $s }}</span><span>{{ $n }}</span></div>
    @empty
    <div class="kecil">Belum ada pesanan.</div>
    @endforelse
  </div>
  <div class="panel">
    <b>Produk terlaris</b>
    @forelse($terlaris as $nama => $qty)
    <div class="rb"><span>{{ $nama }}</span><span>{{ $qty }} pcs</span></div>
    @empty
    <div class="kecil">Belum ada penjualan.</div>
    @endforelse
  </div>
</div>

<div class="panel">
  <b>Stok menipis (5 atau kurang)</b>
  @forelse($menipis as $m)
  <div class="rb"><span>{{ $m['produk'] }} · {{ $m['ukuran'] }} / {{ $m['warna'] }}</span><span><span class="pil {{ $m['stok'] < 1 ? 'off' : '' }}">{{ $m['stok'] < 1 ? 'Habis' : 'Sisa '.$m['stok'] }}</span></span></div>
  @empty
  <div class="kecil">Semua stok aman.</div>
  @endforelse
</div>
@endsection
