@extends('toko.layout')
@section('isi')
<h1>Pesanan dibuat</h1><div class="card"><p>Nomor pesanan: {{ $hasil['id'] }}</p><p>Subtotal: Rp{{ number_format($hasil['subtotal'],0,',','.') }}</p><p>Ongkir: Rp{{ number_format($hasil['ongkir'],0,',','.') }}</p><h2>Total Rp{{ number_format($hasil['total'],0,',','.') }}</h2><p>Status: Menunggu pembayaran</p><p>Transfer bank belum diaktifkan. Jangan melakukan pembayaran dahulu.</p></div><a href="/toko">Kembali ke toko</a>
@endsection
