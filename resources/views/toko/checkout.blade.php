@extends('toko._layout')
@section('judul', 'Checkout')
@section('tanpa_wa', '1')
@section('isi')
@include('toko._gaya')
<h1>Checkout</h1>
@if(session('galat'))<div class="galat-kotak">{{ session('galat') }}</div>@endif
@if($galatKota)<div class="galat-kotak">{{ $galatKota }}</div>@endif
@if($errors->any())<div class="galat-kotak">@foreach($errors->all() as $e){{ $e }}<br>@endforeach</div>@endif

<form method="POST" action="{{ route('checkout.simpan') }}" class="dua">
  @csrf
  <div>
    <div class="panel">
      <h2>Alamat pengiriman</h2>
      <label class="fl" for="nama">Nama penerima</label>
      <input class="in" id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" required>
      <label class="fl" for="wa">Nomor WhatsApp</label>
      <input class="in" id="wa" name="wa" value="{{ old('wa') }}" placeholder="08xxxxxxxxxx" maxlength="25" required>
      <label class="fl" for="alamat">Alamat lengkap</label>
      <textarea class="in" id="alamat" name="alamat" rows="3" maxlength="300" required>{{ old('alamat') }}</textarea>
      <label class="fl" for="kota">Kota</label>
      <select class="in" id="kota" name="kota" required>
        <option value="">Pilih kota</option>
        @foreach($kota as $k)<option value="{{ $k }}" @selected(old('kota') === $k)>{{ $k }}</option>@endforeach
      </select>
      <label class="fl" for="kode_pos">Kode pos (opsional)</label>
      <input class="in" id="kode_pos" name="kode_pos" value="{{ old('kode_pos') }}" maxlength="10">
      <label class="fl" for="catatan">Catatan (opsional)</label>
      <input class="in" id="catatan" name="catatan" value="{{ old('catatan') }}" maxlength="200">
    </div>

    <div class="panel" style="margin-top:16px">
      <h2>Pengiriman</h2>
      <div id="kurir" class="opsi-kurir"><span class="kecil">Pilih kota terlebih dahulu.</span></div>
    </div>

    <div class="panel opsi-bayar" style="margin-top:16px">
      <h2>Pembayaran</h2>
      <label><span><input type="radio" name="metode_bayar" value="transfer_bank" checked> Transfer Bank<br><span class="kecil">Konfirmasi lewat WhatsApp setelah transfer</span></span></label>
      <label><span><input type="radio" name="metode_bayar" value="midtrans"> Midtrans (kartu kredit, Virtual Account, GoPay, Alfamart)<br><span class="kecil">Bayar lewat popup, status diperbarui otomatis</span></span></label>
    </div>
  </div>

  <div class="panel">
    <h2>Ringkasan</h2>
    @foreach($keranjang as $i)
      <div class="rb"><span>{{ $i['nama'] }} ({{ $i['ukuran'] }}/{{ $i['warna'] }}) × {{ $i['qty'] }}</span><span>Rp {{ number_format($i['harga'] * $i['qty'], 0, ',', '.') }}</span></div>
    @endforeach
    <div class="rb"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
    <div class="rb"><span>Ongkir</span><span id="r-ongkir">-</span></div>
    <div class="rb tebal"><span>Total</span><span id="r-total">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
    <button type="submit" class="utama" id="kirim" style="width:100%;margin-top:12px" disabled>Buat Pesanan</button>
    <p class="kecil" style="margin-bottom:0">Harga dan stok diperiksa ulang saat pesanan dibuat.</p>
  </div>
</form>
@endsection

@push('skrip')
<script>
(function () {
  const sub = {{ (int) $subtotal }};
  const selKota = document.getElementById('kota');
  const box = document.getElementById('kurir');
  const tombol = document.getElementById('kirim');
  const lama = @json(old('kurir'));
  let ongkir = 0;

  function hitung() {
    document.getElementById('r-ongkir').textContent = ongkir ? rupiah(ongkir) : '-';
    document.getElementById('r-total').textContent = rupiah(sub + ongkir);
  }
  function pilih() { ongkir = Number(this.dataset.ongkir); tombol.disabled = false; hitung(); }

  async function muat() {
    ongkir = 0; tombol.disabled = true; hitung();
    if (!selKota.value) { box.innerHTML = '<span class="kecil">Pilih kota terlebih dahulu.</span>'; return; }
    box.innerHTML = '<span class="kecil">Memuat tarif...</span>';
    const r = await api('/checkout/ongkir?kota=' + encodeURIComponent(selKota.value));
    const d = (r.data && r.data.data) || [];
    if (!r.ok || !d.length) { box.innerHTML = '<span class="kecil">Pengiriman ke kota ini belum tersedia.</span>'; return; }
    box.innerHTML = d.map(o => `<label><span><input type="radio" name="kurir" value="${esc(o.kurir)}" data-ongkir="${o.ongkir}" ${o.kurir === lama ? 'checked' : ''} required> ${esc(o.kurir)}<br><span class="kecil">${o.kg} kg × ${rupiah(o.biaya_per_kg)}</span></span><b>${rupiah(o.ongkir)}</b></label>`).join('');
    box.querySelectorAll('input').forEach(x => x.addEventListener('change', pilih));
    const on = box.querySelector('input:checked'); if (on) pilih.call(on);
  }

  selKota.addEventListener('change', muat);
  if (selKota.value) muat(); else hitung();
})();
</script>
@endpush
