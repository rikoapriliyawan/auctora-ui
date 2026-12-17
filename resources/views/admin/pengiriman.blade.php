@extends('layout')
@section('judul','Pengiriman')
@section('isi')
<h1>Pengiriman online</h1>
<div class="kartu">
<form method="get" class="baris" action="{{ route('pengiriman.index') }}">
<label>Status<select name="status"><option value="">Semua status</option>@foreach(['menunggu_pembayaran','dibayar','diproses','dikemas','dikirim','selesai','dibatalkan'] as $s)<option value="{{ $s }}" @selected($filter===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select></label>
<button type="submit">Filter</button>
</form>
<div style="overflow-x:auto">
<table><thead><tr><th>Pelanggan</th><th>Kurir</th><th>Status</th><th>Resi</th><th>Aksi</th></tr></thead><tbody>
@forelse($hasil['data'] as $p)
<tr><td>{{ $p['nama_pelanggan'] }}<br><small>{{ substr($p['id'],0,8) }}</small></td><td>{{ $p['kurir'] }}</td><td>{{ ucfirst(str_replace('_',' ',$p['status'])) }}</td><td>{{ $p['nomor_resi'] ?? '-' }}</td><td><a class="tombol" href="{{ route('pengiriman.show',$p['id']) }}">Detail</a></td></tr>
@empty
<tr><td colspan="5">Belum ada pesanan online untuk filter ini.</td></tr>
@endforelse
</tbody></table>
</div>
<div class="baris" style="margin-top:16px;gap:16px">
@if($hasil['halaman']>1)<a class="tombol" href="{{ route('pengiriman.index',['page'=>$hasil['halaman']-1,'status'=>$filter]) }}">Sebelumnya</a>@endif
<span>Halaman {{ $hasil['halaman'] }}</span>
@if($hasil['berikutnya'])<a class="tombol" href="{{ route('pengiriman.index',['page'=>$hasil['halaman']+1,'status'=>$filter]) }}">Berikutnya</a>@endif
</div>
</div>
@endsection
