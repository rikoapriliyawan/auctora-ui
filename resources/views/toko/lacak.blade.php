@extends('toko._layout')
@section('judul', 'Lacak Pesanan')
@section('isi')
@include('toko._gaya')
<h1>Lacak Pesanan</h1>
@if(session('galat'))
<div class="galat-kotak">{{ session('galat') }}</div>
@endif

<form method="GET" action="{{ route('lacak') }}" class="filter">
  <input type="search" name="wa" value="{{ $wa }}" placeholder="Nomor WhatsApp saat memesan (08xxxxxxxxxx)" required>
  <button type="submit">Cari</button>
</form>

@if($galat)
  <div class="galat-kotak">{{ $galat }}</div>
@elseif(is_array($pesanan) && count($pesanan) === 0)
  <div class="kosong">Tidak ada pesanan untuk nomor ini.</div>
@elseif(is_array($pesanan))
  @foreach($pesanan as $o)
    @php
      $ringkasItem = collect($o['items'])->map(fn ($i) => $i['nama'].' ('.$i['ukuran'].'/'.$i['warna'].') × '.$i['qty'])->implode(', ');
    @endphp
    <div class="panel" style="margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap">
        <b>{{ $o['kode'] }}</b><span class="pil-status">{{ $o['status_label'] }}</span>
      </div>
      <div class="kecil" style="margin:6px 0">{{ $ringkasItem }}</div>
      <div>Total: <b>Rp {{ number_format($o['total'], 0, ',', '.') }}</b> · {{ $o['kurir'] }} ke {{ $o['kota'] }}</div>
      @if(! empty($o['resi']))
      <div>Resi: <b>{{ $o['resi'] }}</b></div>
      @endif
      <ul class="tl">
        @foreach($o['timeline'] as $t)
          @php
            $waktu = \Carbon\Carbon::parse($t['waktu'])->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB';
            if (! empty($t['catatan'])) { $waktu .= ' · '.$t['catatan']; }
          @endphp
          <li class="{{ $loop->last ? 'akhir' : '' }}">{{ $t['label'] }}
            <small>{{ $waktu }}</small>
          </li>
        @endforeach
      </ul>
    </div>
  @endforeach
@else
  <div class="kosong">Masukkan nomor WhatsApp yang dipakai saat memesan.</div>
@endif
@endsection
