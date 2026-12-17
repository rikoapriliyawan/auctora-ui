@extends('toko.layout')
@section('isi')
<h1>Pembayaran transfer bank</h1>
@if(session('galat'))<p class="notice">{{ session('galat') }}</p>@endif
@if(session('sukses'))<p class="notice">{{ session('sukses') }}</p>@endif
@foreach($errors->all() as $e)<p class="notice">{{ $e }}</p>@endforeach
<div class="card"><p>Nomor pesanan: {{ $pesanan['id'] }}</p><h2>Total Rp{{ number_format($pesanan['total'],0,',','.') }}</h2><p>Status pesanan: {{ str_replace('_',' ',$pesanan['status']) }}</p>
@if(in_array($pesanan['status'],['dibatalkan','kedaluwarsa']))<p>Pesanan tidak aktif. Jangan transfer.</p>
@elseif($bayar && $bayar['status']==='dikonfirmasi')<p>Pembayaran dikonfirmasi. Status pesanan akan disinkronkan.</p>
@elseif($pesanan['status']!=='menunggu_pembayaran')<p>Pesanan tidak memerlukan transfer baru.</p>
@elseif($bayar && $bayar['rekening'])
<h3>{{ $bayar['rekening']['nama_bank'] }}</h3><p>Atas nama: {{ $bayar['rekening']['atas_nama'] }}</p><p>Rekening: <strong id="rekening">{{ $bayar['rekening']['nomor_rekening'] }}</strong> <button type="button" data-copy="rekening">Salin</button></p>
<p>Nominal: <strong id="nominal">{{ $bayar['nominal'] }}</strong> <button type="button" data-copy="nominal">Salin</button></p>
<p>Transfer sesuai nominal, lalu kirim bukti melalui WhatsApp. Instruksi dibuat bukan berarti dana sudah masuk.</p>
@if(!empty($konten['wa']) && preg_match('/^[0-9]{8,16}$/',$konten['wa']))<a href="https://wa.me/{{ $konten['wa'] }}?text={{ rawurlencode('Halo Auctora, saya ingin konfirmasi transfer pesanan '.$pesanan['id'].' sebesar Rp'.$bayar['nominal'].'. Saya akan lampirkan bukti transfer.') }}" target="_blank" rel="noopener noreferrer">Konfirmasi via WhatsApp</a>@else<p>Nomor WhatsApp toko belum diatur. Hubungi pemilik sebelum transfer.</p>@endif
@elseif($bayar)<p>Instruksi lama belum memiliki rekening. Hubungi pemilik.</p>
@elseif(count($bank))<form method="post" action="/toko/pembayaran">@csrf<label>Rekening tujuan<select name="rekening_id" required><option value="">Pilih bank</option>@foreach($bank as $b)<option value="{{ $b['id'] }}">{{ $b['nama_bank'] }} — {{ $b['atas_nama'] }}</option>@endforeach</select></label><button>Buat instruksi transfer</button></form>
@else<p>Belum ada rekening aktif. Jangan transfer.</p>@endif
<p><a href="/toko/pembayaran">Perbarui status</a></p></div><p><a href="/toko">Kembali ke toko</a></p>
<script>document.querySelectorAll('[data-copy]').forEach(b=>b.addEventListener('click',async()=>{try{await navigator.clipboard.writeText(document.getElementById(b.dataset.copy).textContent);b.textContent='Tersalin';}catch(e){b.textContent='Salin manual';}}));</script>
@endsection
