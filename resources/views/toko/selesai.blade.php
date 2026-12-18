@extends('toko._layout')
@section('judul', 'Pesanan Dibuat')
@section('tanpa_wa', '1')
@section('isi')
@include('toko._gaya')
@php
  $metode = $p['metode_bayar'] ?? 'transfer_bank';
  $menunggu = ($p['status'] ?? 'menunggu_pembayaran') === 'menunggu_pembayaran';
  $pesanWa = 'Halo Auctora Collection, saya sudah transfer untuk pesanan '.$p['kode'].' a.n. '.$p['nama'].' sebesar Rp '.number_format($p['total'], 0, ',', '.').'. Mohon dikonfirmasi.';
@endphp
<h1>Pesanan berhasil dibuat</h1>
<div class="dua">
  <div>
    <div class="panel">
      <h2>Kode pesanan: {{ $p['kode'] }}</h2>
      <p class="kecil" style="margin-top:0">Simpan kode ini. Anda juga bisa melacak pesanan memakai nomor WhatsApp.</p>
      <div class="rb"><span>Status</span><span class="pil-status">{{ $p['status_label'] ?? 'Menunggu pembayaran' }}</span></div>
      <div class="rb tebal"><span>Total</span><span>Rp {{ number_format($p['total'], 0, ',', '.') }}</span></div>
    </div>

    @if($metode === 'midtrans')
    <div class="panel" style="margin-top:16px">
      <h2>Pembayaran Midtrans</h2>
      @if($menunggu)
      <p class="kecil" style="margin-top:0">Pilih kartu kredit, Virtual Account, GoPay, atau Alfamart di popup pembayaran.</p>
      <button type="button" class="utama" id="bayar" style="width:100%">Bayar Sekarang</button>
      <p class="kecil" id="info-bayar" style="margin:10px 0 0"></p>
      <p class="kecil" style="margin:6px 0 0">Sudah membayar? <a href="#" id="cek" style="text-decoration:underline">Perbarui status</a></p>
      @else
      <p style="margin:0">Status pembayaran: <b>{{ $p['status_label'] ?? '' }}</b></p>
      @endif
    </div>
    @else
    <div class="panel" style="margin-top:16px">
      <h2>Transfer ke rekening</h2>
      @forelse($rekening as $r)
        <div class="rek"><div>{{ $r['bank'] }}</div><b>{{ $r['nomor'] }}</b><div class="kecil">a.n. {{ $r['atas_nama'] }}</div></div>
      @empty
        <p class="kecil">Daftar rekening belum dapat dimuat. Hubungi kami lewat WhatsApp.</p>
      @endforelse
      <a class="wa-btn" target="_blank" rel="noopener" href="https://wa.me/{{ config('toko.wa') }}?text={{ rawurlencode($pesanWa) }}">Konfirmasi pembayaran via WhatsApp</a>
      <p class="kecil" style="margin-bottom:0">Pesanan diproses setelah pembayaran kami konfirmasi.</p>
    </div>
    @endif
  </div>

  <div class="panel">
    <h2>Ringkasan</h2>
    @foreach($p['items'] as $i)
      <div class="rb"><span>{{ $i['nama'] }} ({{ $i['ukuran'] }}/{{ $i['warna'] }}) × {{ $i['qty'] }}</span><span>Rp {{ number_format($i['harga'] * $i['qty'], 0, ',', '.') }}</span></div>
    @endforeach
    <div class="rb"><span>Subtotal</span><span>Rp {{ number_format($p['subtotal'], 0, ',', '.') }}</span></div>
    <div class="rb"><span>Ongkir ({{ $p['kurir'] }}, {{ $p['kota'] }})</span><span>Rp {{ number_format($p['ongkir'], 0, ',', '.') }}</span></div>
    <div class="rb tebal"><span>Total</span><span>Rp {{ number_format($p['total'], 0, ',', '.') }}</span></div>
    <p style="margin-bottom:0"><a href="{{ route('lacak', ['wa' => $p['wa']]) }}" style="text-decoration:underline">Lacak pesanan ini</a></p>
  </div>
</div>
@endsection

@if($metode === 'midtrans' && $menunggu)
@push('skrip')
<script>
(function () {
  const kode = @json($p['kode']);
  const tombol = document.getElementById('bayar');
  const info = document.getElementById('info-bayar');

  function muatSnap(url, key) {
    return new Promise(function (ok, gagal) {
      if (window.snap) { ok(); return; }
      const s = document.createElement('script');
      s.src = url; s.setAttribute('data-client-key', key);
      s.onload = ok; s.onerror = function () { gagal(new Error('Popup pembayaran tidak dapat dimuat.')); };
      document.head.appendChild(s);
    });
  }

  async function sinkron() {
    const r = await api('/checkout/midtrans/sinkron', 'POST', {kode: kode});
    if (r.ok) { location.reload(); } else { toast((r.data && r.data.detail) || 'Gagal memperbarui status', true); }
  }

  tombol.addEventListener('click', async function () {
    tombol.disabled = true; info.textContent = 'Menyiapkan pembayaran...';
    try {
      const r = await api('/checkout/midtrans/token', 'POST', {kode: kode});
      if (!r.ok) { throw new Error((r.data && r.data.detail) || 'Gagal menyiapkan pembayaran.'); }
      const d = r.data.data;
      await muatSnap(d.snap_js, d.client_key);
      info.textContent = '';
      window.snap.pay(d.token, {
        onSuccess: sinkron,
        onPending: sinkron,
        onError: function () { toast('Pembayaran gagal. Coba lagi.', true); },
        onClose: function () { info.textContent = 'Popup ditutup. Klik Bayar Sekarang untuk melanjutkan.'; }
      });
    } catch (e) {
      info.textContent = e.message; toast(e.message, true);
    }
    tombol.disabled = false;
  });

  document.getElementById('cek').addEventListener('click', function (e) { e.preventDefault(); sinkron(); });
})();
</script>
@endpush
@endif
