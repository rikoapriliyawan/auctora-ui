@extends('toko.layout')
@section('isi')
<h1>Checkout</h1><a href="/toko">Kembali ke katalog</a>
@foreach($errors->all() as $e)<p class="notice">{{ $e }}</p>@endforeach
@if($pending)<div class="notice">Checkout sebelumnya belum selesai. Ulangi dengan data yang sama.</div><form method="post">@csrf<button>Ulangi checkout</button></form>
@elseif(!$items)<p>Keranjang kosong.</p>
@else
@php($subtotal=collect($items)->sum(fn($i)=>$i['harga_jual']*$i['jumlah']))
@php($berat=collect($items)->sum(fn($i)=>$i['berat_gram']*$i['jumlah']))
<div class="card">@foreach($items as $i)<p>{{ $i['nama'] }} {{ $i['ukuran'] }}/{{ $i['warna'] }} × {{ $i['jumlah'] }} — Rp{{ number_format($i['harga_jual']*$i['jumlah'],0,',','.') }}</p>@endforeach<p>Berat: {{ $berat }} gram</p><p>Subtotal: Rp{{ number_format($subtotal,0,',','.') }}</p></div>
<form method="post" style="display:grid;gap:12px">@csrf<label>Nama lengkap<input required name="nama_pelanggan" maxlength="100" value="{{ old('nama_pelanggan') }}"></label><label>Nomor WhatsApp<input required name="nomor_wa" inputmode="numeric" pattern="[0-9]{8,16}" value="{{ old('nomor_wa') }}"></label><label>Alamat lengkap<textarea required name="alamat" maxlength="1000">{{ old('alamat') }}</textarea></label><label>Pengiriman<select required name="tarif_id" id="tarif"><option value="">Pilih kota dan kurir</option>@foreach($tarif as $t)<option value="{{ $t['id'] }}" data-rate="{{ $t['tarif_per_kg'] }}">{{ $t['kota'] }} — {{ $t['kurir'] }} (Rp{{ number_format($t['tarif_per_kg'],0,',','.') }}/kg)</option>@endforeach</select></label><p id="estimasi"></p><p>Harga dan ongkir final dihitung server. Pilih rekening transfer bank setelah pesanan dibuat.</p><button @disabled(!$tarif)>Buat pesanan</button></form>
<script>const t=document.getElementById('tarif');t.onchange=()=>{const rate=t.selectedOptions[0]?.dataset.rate;document.getElementById('estimasi').textContent=rate===undefined?'': 'Estimasi total: Rp'+({{ $subtotal }}+Math.ceil({{ $berat }}/1000)*Number(rate)).toLocaleString('id-ID');};</script>
@endif
@endsection
