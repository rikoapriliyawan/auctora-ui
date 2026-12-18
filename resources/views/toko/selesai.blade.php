@extends('toko._layout')
@section('judul', 'Pesanan Dibuat')
@section('tanpa_wa', '1')
@section('isi')
@include('toko._gaya')
@php
  $pesanWa = 'Halo Auctora Collection, saya sudah transfer untuk pesanan '.$p['kode'].' a.n. '.$p['nama'].' sebesar Rp '.number_format($p['total'], 0, ',', '.').'. Mohon dikonfirmasi.';
@endphp
<h1>Pesanan berhasil dibuat</h1>
<div class="dua">
  <div>
    <div class="panel">
      <h2>Kode pesanan: {{ $p['kode'] }}</h2>
      <p class="kecil" style="margin-top:0">Simpan kode ini. Anda juga bisa melacak pesanan memakai nomor WhatsApp.</p>
      <div class="rb tebal"><span>Total transfer</span><span>Rp {{ number_format($p['total'], 0, ',', '.') }}</span></div>
    </div>

    <div class="panel" style="margin-top:16px">
      <h2>Transfer ke rekening</h2>
      @forelse($rekening as $r)
        <div class="rek"><div>{{ $r['bank'] }}</div><b>{{ $r['nomor'] }}</b><div class="kecil">a.n. {{ $r['atas_nama'] }}</div></div>
      @empty
        <p class="kecil">Daftar rekening belum dapat dimuat. Hubungi kami lewat WhatsApp.</p>
      @endforelse
      <a class="wa-btn" target="_blank" rel="noopener" href="https://wa.me/{{ config('toko.wa') }}?text={{ rawurlencode($pesanWa) }}">Konfirmasi pembayaran via WhatsApp</a>
      <p class="kecil" style="margin-bottom:0">Pesanan diproses setelah pembayaran kami konfirmasi.</p>
    </div>
  </div>

  <div class="panel">
    <h2>Ringkasan</h2>
    @foreach($p['items'] as $i)
      <div class="rb"><span>{{ $i['nama'] }} ({{ $i['ukuran'] }}/{{ $i['warna'] }}) × {{ $i['qty'] }}</span><span>Rp {{ number_format($i['harga'] * $i['qty'], 0, ',', '.') }}</span></div>
    @endforeach
    <div class="rb"><span>Subtotal</span><span>Rp {{ number_format($p['subtotal'], 0, ',', '.') }}</span></div>
    <div class="rb"><span>Ongkir ({{ $p['kurir'] }}, {{ $p['kota'] }})</span><span>Rp {{ number_format($p['ongkir'], 0, ',', '.') }}</span></div>
    <div class="rb tebal"><span>Total</span><span>Rp {{ number_format($p['total'], 0, ',', '.') }}</span></div>
    <p style="margin-bottom:0"><a href="{{ route('lacak', ['wa' => $p['wa']]) }}" style="text-decoration:underline">Lacak pesanan ini</a></p>
  </div>
</div>
@endsection
