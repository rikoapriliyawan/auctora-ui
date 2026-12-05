@extends('layout')
@section('judul', 'Detail Transaksi')
@section('isi')
<h1>Detail Transaksi</h1>
<p><a href="{{ route('transaksi.index') }}">&larr; Kembali ke buku transaksi</a></p>

<div class="kartu">
  <p class="redup">ID pesanan: {{ $pesanan['id'] }}</p>
  <p>
    Waktu: <b>{{ \Carbon\Carbon::parse($pesanan['dibuat_pada'])->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</b><br>
    Pelanggan: <b>{{ $pesanan['nama_pelanggan'] ?? '-' }}</b><br>
    Dibuat oleh: <b>{{ $pesanan['dibuat_oleh'] }}</b>
  </p>
  <table>
    <thead><tr><th>Barang</th><th class="kn">Harga</th><th class="kn">Jumlah</th><th class="kn">Subtotal</th></tr></thead>
    <tbody>
    @foreach($pesanan['item'] as $i)
      <tr>
        <td>{{ $i['nama'] }}</td>
        <td class="kn">Rp {{ number_format($i['harga'], 0, ',', '.') }}</td>
        <td class="kn">{{ $i['jumlah'] }}</td>
        <td class="kn">Rp {{ number_format($i['subtotal'], 0, ',', '.') }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="total">Total: Rp {{ number_format($pesanan['total'], 0, ',', '.') }}</div>
</div>

<div class="kartu">
  <h2 style="margin-top:0;font-size:18px">Pembayaran</h2>
  @if(! $pembayaran)
    <p class="redup">Belum ada pembayaran untuk pesanan ini.</p>
  @elseif($pembayaran['status'] === 'dikonfirmasi')
    <p><span class="badge hijau">Dikonfirmasi</span>
      @if($pembayaran['dikonfirmasi_pada'])
        pada {{ \Carbon\Carbon::parse($pembayaran['dikonfirmasi_pada'])->setTimezone(config('app.timezone'))->format('d M Y H:i') }}
      @endif
    </p>
    <p>Nominal: Rp {{ number_format($pembayaran['nominal'], 0, ',', '.') }} ({{ $pembayaran['metode'] }})</p>
  @else
    <p><span class="badge kuning">Menunggu konfirmasi</span></p>
    <p>Nominal tagihan: Rp {{ number_format($pembayaran['nominal'], 0, ',', '.') }} ({{ $pembayaran['metode'] }})</p>
    <form method="POST" action="{{ route('transaksi.konfirmasi', $pesanan['id']) }}">
      @csrf
      <input type="hidden" name="pembayaran_id" value="{{ $pembayaran['id'] }}">
      <label>Nominal diterima (Rp)
        <input type="number" name="nominal_diterima" min="1" value="{{ old('nominal_diterima', $pembayaran['nominal']) }}" style="max-width:240px" required>
      </label>
      <label>Catatan (opsional)
        <input name="catatan" maxlength="255" value="{{ old('catatan') }}">
      </label>
      <button type="submit">Konfirmasi pembayaran</button>
    </form>
  @endif
</div>
@endsection
