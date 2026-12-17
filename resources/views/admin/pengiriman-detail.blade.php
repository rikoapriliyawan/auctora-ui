@extends('layout')
@section('judul','Detail Pengiriman')
@section('isi')
<h1>Detail pengiriman</h1>
<div class="baris" style="margin-bottom:20px;gap:16px"><a href="{{ route('pengiriman.index') }}">Kembali ke pengiriman</a><a href="{{ route('transaksi.show',$pesanan['id']) }}">Detail pembayaran</a></div>
<div class="kartu">
<p class="redup" style="overflow-wrap:anywhere">ID: {{ $pesanan['id'] }}</p>
<p>Pelanggan: <b>{{ $pesanan['nama_pelanggan'] }}</b></p>
<p>Nomor WA: {{ $pesanan['nomor_wa'] }}</p>
<p>Alamat: {{ $pesanan['alamat'] }}, {{ $pesanan['kota'] }}</p>
<p>Kurir: {{ $pesanan['kurir'] }}</p>
<p>Resi: {{ $pesanan['nomor_resi'] ?? 'Belum tersedia' }}</p>
<p>Status: <b>{{ ucfirst(str_replace('_',' ',$pesanan['status'])) }}</b></p>
@if($status_berikutnya)
<form action="{{ route('pengiriman.update',$pesanan['id']) }}" method="post" style="display:grid;gap:12px;justify-items:start">
@csrf
<input type="hidden" name="status" value="{{ $status_berikutnya }}">
@if($status_berikutnya==='dikirim')<label>Nomor resi<input name="nomor_resi" value="{{ old('nomor_resi') }}" required maxlength="100"></label>@endif
<button type="submit">Tandai {{ $status_berikutnya }}</button>
</form>
@elseif($pesanan['status']==='menunggu_pembayaran')
<p>Konfirmasi pembayaran di Buku Transaksi sebelum memproses pengiriman.</p>
@else
<p>Tidak ada perubahan status pengiriman lanjutan.</p>
@endif
</div>
<div class="kartu"><h2>Riwayat status</h2>
@forelse($riwayat as $r)
<p>{{ ucfirst(str_replace('_',' ',$r['status'])) }} — {{ \Carbon\Carbon::parse($r['created_at'],config('app.timezone'))->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
@empty<p>Belum ada riwayat.</p>@endforelse
</div>
@endsection
