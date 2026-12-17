@extends('layout')
@section('judul', 'Buku Transaksi')
@section('isi')
<h1>Buku Transaksi</h1>

@if($galat)<div class="notif galat">{{ $galat }}</div>@endif

<form method="GET" action="{{ route('transaksi.index') }}" class="kartu baris">
  <label>Dari tanggal <input type="date" name="dari" value="{{ request('dari') }}"></label>
  <label>Sampai tanggal <input type="date" name="sampai" value="{{ request('sampai') }}"></label>
  <button type="submit">Terapkan</button>
  <a class="tombol" style="background:#4b5468" href="{{ route('transaksi.index') }}">Reset</a>
</form>

<div class="kartu">
<table>
  <thead><tr><th>Waktu</th><th>Pelanggan</th><th class="kn">Total</th><th>Kasir</th><th>Status pesanan</th><th>Pembayaran</th><th></th></tr></thead>
  <tbody>
  @forelse($daftar as $p)
    @php($bayar = $pembayaran->get($p['id']))
    @php($st = $bayar['status'] ?? null)
    <tr>
      <td>{{ \Carbon\Carbon::parse($p['dibuat_pada'])->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</td>
      <td>{{ $p['nama_pelanggan'] ?? '-' }}</td>
      <td class="kn">Rp {{ number_format($p['total'], 0, ',', '.') }}</td>
      <td>{{ $p['dibuat_oleh'] }}</td>
      <td>{{ ucfirst(str_replace('_',' ',$p['status'] ?? 'POS')) }}</td>
      <td>
        @if($st === 'dibatalkan')<span class="badge abu">Dibatalkan</span>
        @elseif(in_array($p['status'] ?? null,['dibatalkan','kedaluwarsa']) && !$st)<span class="badge abu">Tidak ada pembayaran</span>
        @elseif($st === 'dikonfirmasi')<span class="badge hijau">Dikonfirmasi</span>
        @elseif($st === 'menunggu_konfirmasi')<span class="badge kuning">Menunggu konfirmasi</span>
        @else<span class="badge abu">Belum ada pembayaran</span>@endif
      </td>
      <td><a href="{{ route('transaksi.show', $p['id']) }}">Detail</a></td>
    </tr>
  @empty
    <tr><td colspan="7" class="redup">Belum ada transaksi pada rentang ini.</td></tr>
  @endforelse
  </tbody>
</table>
</div>
@endsection
