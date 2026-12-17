@extends('layout')
@section('judul', 'Detail Transaksi')
@section('isi')
@if(($pesanan['dibuat_oleh'] ?? '') === 'toko-online')
<p><a class="tombol" href="{{ route('pengiriman.show',$pesanan['id']) }}">Kelola pengiriman</a></p>
@endif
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
  @if(!empty($pembayaran['rekening']))<p>Rekening tujuan: {{ $pembayaran['rekening']['nama_bank'] }} — {{ $pembayaran['rekening']['nomor_rekening'] }} ({{ $pembayaran['rekening']['atas_nama'] }})</p>@endif
  <p>Status pesanan: {{ str_replace('_',' ',$pesanan['status'] ?? 'POS') }}</p>
  @if(in_array($pesanan['status'] ?? null,['dibatalkan','kedaluwarsa']))
    <p>Pesanan tidak aktif. Pembayaran tidak diperbolehkan.</p>
  @elseif(! $pembayaran)
    <p class="redup">Belum ada pembayaran untuk pesanan ini.</p>
    @if(($pesanan['status'] ?? null)==='menunggu_pembayaran')
      @if(count($bank ?? []))<form method="post" action="/transaksi/{{ $pesanan['id'] }}/transfer">@csrf<label>Rekening tujuan<select name="rekening_id" required>@foreach($bank as $b)<option value="{{ $b['id'] }}">{{ $b['nama_bank'] }} — {{ $b['atas_nama'] }}</option>@endforeach</select></label><button>Buat instruksi transfer</button></form>
      @else<p><a href="/admin/rekening-bank">Tambahkan rekening aktif terlebih dahulu.</a></p>@endif
    @endif
  @elseif($pembayaran['status'] === 'dibatalkan')
    <p>Pembayaran dibatalkan.</p>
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
  @if(in_array($pesanan['status'] ?? null,['menunggu_pembayaran','dibatalkan'],true) && ($pembayaran['status'] ?? null)!=='dikonfirmasi')
    <hr><form method="post" action="/transaksi/{{ $pesanan['id'] }}/batal" onsubmit="return confirm('Pastikan dana belum diterima. Batalkan dan lepaskan stok?')">@csrf
      <label><input style="display:inline;width:auto" type="checkbox" name="dana_belum_masuk" value="1" required> Saya sudah memastikan dana belum diterima.</label>
      <button type="submit" class="kecil">{{ ($pesanan['status'] ?? null)==='dibatalkan'?'Ulangi pengembalian stok':'Batalkan pesanan online' }}</button>
    </form>
  @endif
</div>
@endsection
