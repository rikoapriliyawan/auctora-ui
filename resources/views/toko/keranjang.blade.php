@extends('toko._layout')
@section('judul', 'Keranjang')
@section('isi')
<h1>Keranjang Belanja</h1>
<div id="isi"><div class="kosong">Memuat...</div></div>
<div id="ringkas" hidden>
  <div class="total"><span>Total</span><span id="total">Rp 0</span></div>
  <a class="utama" style="display:block;text-align:center" href="/checkout">Lanjut ke Checkout</a>
</div>
@endsection

@push('skrip')
<script>
(function () {
  const isi = document.getElementById('isi');
  const ringkas = document.getElementById('ringkas');

  function tampil(d) {
    setBadge(d.jumlah);
    if (!d.item.length) {
      isi.innerHTML = '<div class="kosong">Keranjang masih kosong. <a href="/toko" style="text-decoration:underline">Lihat katalog</a></div>';
      ringkas.hidden = true; return;
    }
    isi.innerHTML = d.item.map(i => `
      <div class="baris" data-k="${esc(i.kunci)}">
        <div>
          <div class="nama">${esc(i.nama)}</div>
          <div class="meta">Ukuran ${esc(i.ukuran)} · ${esc(i.warna)} · ${rupiah(i.harga)}</div>
          <div class="qty">
            <button type="button" data-aksi="kurang" data-qty="${i.qty}">&minus;</button>
            <span>${i.qty}</span>
            <button type="button" data-aksi="tambah" data-qty="${i.qty}">+</button>
          </div>
        </div>
        <div class="kanan">
          <div class="harga">${rupiah(i.harga * i.qty)}</div>
          <button type="button" class="hapus" data-aksi="hapus">Hapus</button>
        </div>
      </div>`).join('');
    document.getElementById('total').textContent = rupiah(d.total);
    ringkas.hidden = false;
  }

  isi.addEventListener('click', async e => {
    const b = e.target.closest('[data-aksi]'); if (!b) return;
    const k = b.closest('.baris').dataset.k;
    let r;
    if (b.dataset.aksi === 'hapus') r = await api('/keranjang/' + k, 'DELETE');
    else {
      const q = Number(b.dataset.qty) + (b.dataset.aksi === 'tambah' ? 1 : -1);
      if (q < 1) return;
      r = await api('/keranjang/' + k, 'PATCH', {qty: q});
    }
    if (r.ok) tampil(r.data); else toast(r.data.pesan || 'Gagal memperbarui', true);
  });

  api('/keranjang/ringkas').then(r => r.ok && tampil(r.data));
})();
</script>
@endpush
