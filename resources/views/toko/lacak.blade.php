@extends('toko.layout')
@section('isi')
<section style="max-width:760px;margin:32px auto">
<h1>Lacak pesanan</h1>
<p>Masukkan ID pesanan dan nomor WhatsApp yang digunakan saat checkout.</p>
<div class="card">
<form method="post" action="{{ route('toko.lacak.proses') }}" style="display:grid;gap:16px">
@csrf
<label>ID pesanan<input name="id" required maxlength="36" value="{{ old('id',$id) }}" placeholder="UUID pesanan"></label>
<label>Nomor WhatsApp<input name="nomor_wa" type="tel" inputmode="numeric" pattern="[0-9]{8,16}" required maxlength="16" placeholder="08... atau 628..."></label>
<button type="submit">Lacak pesanan</button>
</form>
@foreach($errors->all() as $e)<p class="notice" role="alert">{{ $e }}</p>@endforeach
@if($pesan)<p class="notice" role="alert">{{ $pesan }}</p>@endif
</div>
@if($hasil)
@php($p=$hasil['pesanan'])
<div class="card" style="margin-top:20px">
<h2>{{ ucfirst(str_replace('_',' ',$p['status'])) }}</h2>
<p style="overflow-wrap:anywhere">ID: {{ $p['id'] }}</p>
<p>Kurir: <strong>{{ $p['kurir'] }}</strong></p>
<p>Nomor resi: <strong>{{ $p['nomor_resi'] ?? 'Belum tersedia' }}</strong></p>
<h3>Riwayat pesanan</h3>
<ol style="border-left:2px solid #b89b61;padding-left:24px;margin-left:8px;list-style:none">
@forelse($hasil['riwayat'] as $r)
<li style="padding:0 0 20px"><strong style="color:#775b28">{{ ucfirst(str_replace('_',' ',$r['status'])) }}</strong><div><small>{{ \Carbon\Carbon::parse($r['created_at'],config('app.timezone'))->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small></div></li>
@empty
<li>Riwayat belum tersedia.</li>
@endforelse
</ol>
</div>
@endif
</section>
@endsection
