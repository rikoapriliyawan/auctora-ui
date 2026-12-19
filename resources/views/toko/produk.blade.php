@extends('toko._layout')
@section('judul', $p['nama'] ?? 'Produk')
@if($p)
@push('kepala')
<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($p['deskripsi'] ?: $p['nama'].' dari Auctora Collection.'), 150) }}">
<meta property="og:title" content="{{ $p['nama'] }} · Auctora Collection">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($p['deskripsi'] ?: $p['nama']), 150) }}">
@if(! empty($p['gambar']))<meta property="og:image" content="{{ $p['gambar'] }}">@endif
<meta property="og:type" content="product">
@endpush
@endif
@section('isi')
<style>
.dp{display:grid;grid-template-columns:1.1fr 1fr;gap:40px;align-items:start}
@media(max-width:820px){.dp{grid-template-columns:1fr;gap:22px}}
.foto-besar{position:relative;aspect-ratio:3/4;background:var(--soft);overflow:hidden}
.foto-besar img{width:100%;height:100%;object-fit:cover;display:block}
.foto-besar .huruf{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:4rem;font-weight:700;color:#c9c5bb}
.thumbs{display:flex;gap:8px;margin-top:10px;overflow-x:auto}
.thumbs img{width:70px;height:88px;object-fit:cover;border:2px solid transparent;cursor:pointer;flex:0 0 auto}
.thumbs img.on{border-color:var(--ink)}
.dp h1{margin:0 0 6px;font-size:1.9rem}
.dp .harga{font-size:1.25rem}
.aksi{display:flex;gap:10px;flex-wrap:wrap}
.aksi .utama,.aksi .sekunder{flex:1;min-width:150px}
.krumb{font-size:.85rem;color:var(--muted);margin-bottom:14px}
.krumb a{text-decoration:underline;text-underline-offset:3px}
</style>
@if($galat)
<div class="galat">{{ $galat }}</div>
@else
<div class="krumb"><a href="{{ route('toko') }}">Katalog</a> / {{ $p['nama'] }}</div>
<div class="dp">
  <div>
    <div class="foto-besar">
      <img id="foto" alt="{{ $p['nama'] }}" hidden>
      <span class="huruf" id="huruf">{{ mb_substr($p['nama'], 0, 1) }}</span>
    </div>
    <div class="thumbs" id="thumbs"></div>
  </div>
  <div>
    <div class="kecil" style="color:var(--muted)">{{ $p['kategori']['nama'] ?? '' }}</div>
    <h1>{{ $p['nama'] }}</h1>
    <div class="harga">Rp {{ number_format($p['harga_efektif'], 0, ',', '.') }}@if(! empty($p['harga_diskon']))<span class="coret">Rp {{ number_format($p['harga'], 0, ',', '.') }}</span>@endif</div>

    <div class="label">Ukuran</div><div id="ukuran" class="opsi"></div>
    <div class="label">Warna</div><div id="warna" class="opsi"></div>
    <div id="info" class="info"></div>
    <div class="qty"><button type="button" id="kurang">&minus;</button><span id="qty">1</span><button type="button" id="tambah">+</button></div>
    <div class="aksi">
      <button type="button" class="sekunder" id="simpan" disabled>Tambah ke Keranjang</button>
      <button type="button" class="utama" id="beli" disabled>Beli Sekarang</button>
    </div>

    @if(! empty($p['deskripsi']))
    <div style="margin-top:26px;line-height:1.7">{!! nl2br(e($p['deskripsi'])) !!}</div>
    @endif
    <p style="margin-top:22px"><a style="text-decoration:underline" target="_blank" rel="noopener" href="https://wa.me/{{ env('WA_NOMOR', '6281234567890') }}?text={{ rawurlencode('Halo Auctora Collection, saya mau tanya produk '.$p['nama'].'.') }}">Tanya produk ini lewat WhatsApp</a></p>
  </div>
</div>
@endif
@endsection

@if($p)
@push('skrip')
<script>
(function () {
  const p = @json($p, JSON_HEX_TAG | JSON_HEX_AMP);
  let ukuran = null, warna = null, qty = 1, idx = 0;
  const uniq = (arr, f) => [...new Set(arr.map(f))];
  const sama = (a, b) => String(a || '').toLowerCase() === String(b || '').toLowerCase();
  const galeri = () => (p.galeri && p.galeri.length) ? p.galeri : (p.gambar ? [{url: p.gambar, warna: null}] : []);
  const cari = () => p.varian.find(v => v.ukuran === ukuran && v.warna === warna);
  const stokWarna = w => p.varian.filter(v => v.warna === w && (!ukuran || v.ukuran === ukuran)).reduce((a, v) => a + v.stok, 0);
  const stokUkuran = u => p.varian.filter(v => v.ukuran === u && (!warna || v.warna === warna)).reduce((a, v) => a + v.stok, 0);

  function foto() {
    const g = galeri();
    const im = document.getElementById('foto'), hr = document.getElementById('huruf');
    if (g[idx]) { im.src = g[idx].url; im.hidden = false; hr.hidden = true; } else { im.hidden = true; hr.hidden = false; }
    const t = document.getElementById('thumbs'); t.innerHTML = '';
    if (g.length > 1) {
      g.forEach((f, i) => {
        const e = document.createElement('img');
        e.src = f.url; e.alt = f.warna || ''; e.title = f.warna || '';
        if (i === idx) e.className = 'on';
        e.onclick = () => { idx = i; foto(); };
        t.appendChild(e);
      });
    }
  }

  function opsi() {
    const u = document.getElementById('ukuran'); u.innerHTML = '';
    uniq(p.varian, v => v.ukuran).forEach(x => {
      const s = stokUkuran(x);
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'pil' + (x === ukuran ? ' on' : '') + (s < 1 ? ' habis' : '');
      b.disabled = s < 1;
      b.innerHTML = esc(x) + ' <small>(' + s + ')</small>';
      b.onclick = () => { ukuran = x; qty = 1; segarkan(); };
      u.appendChild(b);
    });
    const w = document.getElementById('warna'); w.innerHTML = '';
    uniq(p.varian, v => v.warna).forEach(x => {
      const kode = p.varian.find(v => v.warna === x).kode_warna;
      const s = stokWarna(x);
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'pil' + (x === warna ? ' on' : '') + (s < 1 ? ' habis' : '');
      b.disabled = s < 1;
      b.innerHTML = '<i style="background:' + esc(kode) + '"></i>' + esc(x) + ' <small>(stok ' + s + ')</small>';
      b.onclick = () => {
        warna = x; qty = 1;
        const i = galeri().findIndex(g => g.warna && sama(g.warna, x));
        if (i >= 0) idx = i;
        segarkan();
      };
      w.appendChild(b);
    });
  }

  function segarkan() {
    foto(); opsi();
    const v = ukuran && warna ? cari() : null;
    const info = document.getElementById('info');
    const aktif = !!(v && v.stok > 0);
    document.getElementById('qty').textContent = qty;
    document.getElementById('simpan').disabled = !aktif;
    document.getElementById('beli').disabled = !aktif;
    if (!ukuran || !warna) { info.textContent = 'Pilih ukuran dan warna.'; return; }
    if (!v) { info.textContent = 'Kombinasi ini tidak tersedia.'; return; }
    info.textContent = v.stok < 1 ? 'Stok habis.' : 'Stok tersedia: ' + v.stok;
  }

  async function masukkan() {
    const v = cari(); if (!v) return false;
    const r = await api('/keranjang', 'POST', {produk_id: p.id, varian_id: v.id, qty: qty});
    if (r.ok) { setBadge(r.data.jumlah); return true; }
    toast(r.data.pesan || 'Gagal menambahkan', true);
    return false;
  }

  document.getElementById('kurang').onclick = () => { if (qty > 1) { qty--; segarkan(); } };
  document.getElementById('tambah').onclick = () => {
    const v = ukuran && warna ? cari() : null;
    if (v && qty < v.stok) { qty++; segarkan(); }
  };
  document.getElementById('simpan').onclick = async () => { if (await masukkan()) toast('Ditambahkan ke keranjang'); };
  document.getElementById('beli').onclick = async () => { if (await masukkan()) location.href = '/keranjang'; };

  const us = uniq(p.varian, v => v.ukuran), ws = uniq(p.varian, v => v.warna);
  if (us.length === 1) ukuran = us[0];
  if (ws.length === 1) warna = ws[0];
  segarkan();
})();
</script>
@endpush
@endif
