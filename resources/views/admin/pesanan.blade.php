@extends('admin._layout')
@section('judul', 'Pesanan')
@section('isi')
<div class="kepala"><h1>Pesanan</h1></div>
@if($galat)
<div class="bad">{{ $galat }}</div>
@endif
@php
  $teksAksi = ['dibayar' => 'Konfirmasi Pembayaran', 'diproses' => 'Proses Pesanan', 'dikirim' => 'Tandai Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Batalkan (stok dikembalikan)'];
@endphp
@forelse($pesanan as $o)
  @php
    $ringkasItem = collect($o['items'])->map(fn ($i) => $i['nama'].' ('.$i['ukuran'].'/'.$i['warna'].') × '.$i['qty'])->implode(', ');
    $bisa = $alur[$o['status']] ?? [];
  @endphp
  <details class="kartu">
    <summary>
      <b>{{ $o['kode'] }}</b>
      <span>{{ $o['nama'] }}</span>
      <span>Rp {{ number_format($o['total'], 0, ',', '.') }}</span>
      <span class="pil">{{ $o['status_label'] }}</span>
      <span class="kecil">{{ $o['metode_bayar'] === 'midtrans' ? 'Midtrans' : 'Transfer bank' }}</span>
    </summary>
    <div style="margin-top:12px">
      <div class="rb"><span>WhatsApp</span><span><a class="link" target="_blank" rel="noopener" href="https://wa.me/{{ $o['wa'] }}">{{ $o['wa'] }}</a></span></div>
      <div class="rb"><span>Alamat</span><span style="text-align:right">{{ $o['alamat'] ?? '-' }}, {{ $o['kota'] }} {{ $o['kode_pos'] ?? '' }}</span></div>
      <div class="rb"><span>Pengiriman</span><span>{{ $o['kurir'] }} · {{ $o['berat_gram'] }} g</span></div>
      <div class="rb"><span>Barang</span><span style="text-align:right">{{ $ringkasItem }}</span></div>
      <div class="rb"><span>Subtotal + ongkir</span><span>Rp {{ number_format($o['subtotal'], 0, ',', '.') }} + Rp {{ number_format($o['ongkir'], 0, ',', '.') }}</span></div>
      <div class="rb"><span>Catatan pembeli</span><span style="text-align:right">{{ $o['catatan'] ?? '-' }}</span></div>
      <ul class="tl">
        @foreach($o['timeline'] as $t)
        @php
          $waktu = \Carbon\Carbon::parse($t['waktu'])->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB';
          if (! empty($t['catatan'])) { $waktu .= ' · '.$t['catatan']; }
        @endphp
        <li>{{ $t['label'] }}<small>{{ $waktu }}</small></li>
        @endforeach
      </ul>
      @foreach($bisa as $s)
      <form method="POST" action="{{ route('admin.pesanan.status', $o['id']) }}" class="inline" style="margin-top:10px">
        @csrf
        <input type="hidden" name="status" value="{{ $s }}">
        <div><input class="in" name="catatan" maxlength="200" placeholder="Catatan (opsional), misalnya nomor resi"></div>
        @if($s === 'dikirim')
        <div><input class="in" name="resi" required maxlength="40" placeholder="Nomor resi (wajib)"></div>
        @endif
        <button type="submit" class="btn {{ $s === 'dibatalkan' ? 'merah' : '' }}" @if($s === 'dibatalkan') onclick="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')" @endif>{{ $teksAksi[$s] ?? $s }}</button>
      </form>
      @endforeach
    </div>
  </details>
@empty
  <div class="kosong">Belum ada pesanan.</div>
@endforelse
@endsection
