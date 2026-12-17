@extends('toko.layout')
@section('isi')
<h1>Pesanan dibuat</h1><div class="card"><p>Nomor pesanan: {{ $hasil['id'] }}</p><p>Subtotal: Rp{{ number_format($hasil['subtotal'],0,',','.') }}</p><p>Ongkir: Rp{{ number_format($hasil['ongkir'],0,',','.') }}</p><h2>Total Rp{{ number_format($hasil['total'],0,',','.') }}</h2><p>Status: {{ str_replace('_',' ',$hasil['status'] ?? 'menunggu_pembayaran') }}</p><p><a href="/toko/pembayaran">Lanjut ke pembayaran transfer bank</a></p></div><a href="/toko">Kembali ke toko</a>
@endsection
