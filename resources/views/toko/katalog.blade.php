@extends('toko._layout')
@section('judul', 'Katalog')
@section('isi')
<style>
.mfoto{width:100%;max-height:340px;object-fit:cover;border-radius:10px;background:#e9dfd3;display:block;margin-bottom:8px}
.mfoto[hidden]{display:none}
.thumbs{display:flex;gap:6px;margin-bottom:10px;overflow-x:auto}
.thumbs img{width:54px;height:54px;object-fit:cover;border-radius:8px;border:2px solid transparent;cursor:pointer;flex:0 0 auto}
.thumbs img.on{border-color:var(--ink)}
.pil.habis{opacity:.45;text-decoration:line-through;cursor:not-allowed}
.pil small{color:var(--muted);margin-left:2px}
.dots{display:flex;gap:4px;margin-top:4px}
.dots i{width:12px;height:12px;border-radius:50%;border:1px solid #bbb;display:inline-block}
</style>
<h1>Katalog Produk</h1>

<form method="GET" action="{{ route('toko') }}" class="filter">
  <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk...">
  @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
  <button type="submit">Cari</button>
</form>

<div class="chips">
  <a class="chip {{ request('kategori') ? '' : 'on' }}" href="{{ route('toko', array_filter(['q' => request('q')])) }}">Semua</a>
  @foreach($kategori as $k)
    <a class="chip {{ request('kategori') === $k['slug'] ? 'on' : '' }}"
       href="{{ route('toko', array_filter(['kategori' => $k['slug'], 'q' => request('q')])) }}">{{ $k['nama'] }}</a>
  @endforeach
</div>

@if($galat)
  <div class="galat">{{ $galat }}</div>
@elseif(count($produk) === 0)
  <div class="kosong">Produk tidak ditemukan.</div>
@else
  <div class="grid">
    @foreach($produk as $p)
      <div class="kartu" data-produk="{{ json_encode($p) }}">
        <div class="foto">
          @if(!empty($p['gambar']))<img src="{{ $p['gambar'] }}" alt="{{ $p['nama'] }}">@else{{ mb_substr($p['nama'], 0, 1) }}@endif
        </div>
        <div class="info-kartu">
          <span class="kat">{{ $p['kategori']['nama'] ?? '' }}</span>
          <span class="nama">{{ $p['nama'] }}</span>
          <span class="harga">Rp {{ number_format($p['harga_efektif'], 0, ',', '.') }}
            @if($p['harga_diskon'])<span class="coret">Rp {{ number_format($p['harga'], 0, ',', '.') }}</span>@endif
          </span>
          <span class="dots">
            @foreach(collect($p['varian'] ?? [])->unique('warna')->take(8) as $w)
            <i style="background:{{ $w['kode_warna'] }}" title="{{ $w['warna'] }}"></i>
            @endforeach
          </span>
        </div>
        <button type="button" class="utama">Pilih Varian</button>
      </div>
    @endforeach
  </div>
@endif

<div id="modal" class="overlay" hidden>
  <div class="kotak">
    <button type="button" class="tutup" id="m-tutup" aria-label="Tutup">&times;</button>
    <img id="m-foto" class="mfoto" alt="" hidden>
    <div id="m-thumbs" class="thumbs"></div>
    <h3 id="m-nama" style="margin:0 24px 4px 0"></h3>
    <div id="m-harga" class="harga"></div>
    <div class="label">Ukuran</div><div id="m-ukuran" class="opsi"></div>
    <div class="label">Warna</div><div id="m-warna" class="opsi"></div>
    <div id="m-info" class="info"></div>
    <div class="qty">
      <button type="button" id="m-kurang">&minus;</button><span id="m-qty">1</span><button type="button" id="m-tambah">+</button>
    </div>
    <button type="button" class="utama" id="m-simpan" disabled>Tambah ke Keranjang</button>
  </div>
</div>
@endsection

@push('skrip')
<script>
(function () {
  const modal = document.getElementById('modal');
  let p = null, ukuran = null, warna = null, qty = 1, idx = 0;
  const uniq = (arr, f) => [...new Set(arr.map(f))];
  const sama = (a, b) => String(a || '').toLowerCase() === String(b || '').toLowerCase();
  const galeri = () => p.galeri || [];
  const cari = () => p.varian.find(v => v.ukuran === ukuran && v.warna === warna);
  const stokWarna = w => p.varian.filter(v => v.warna === w && (!ukuran || v.ukuran === ukuran)).reduce((a, v) => a + v.stok, 0);
  const stokUkuran = u => p.varian.filter(v => v.ukuran === u && (!warna || v.warna === warna)).reduce((a, v) => a + v.stok, 0);

  function gambarFoto() {
    const g = galeri();
    const src = g[idx] ? g[idx].url : (p.gambar || '');
    const m = document.getElementById('m-foto');
    if (src) { m.src = src; m.hidden = false; } else { m.hidden = true; }
    const t = document.getElementById('m-thumbs'); t.innerHTML = '';
    if (g.length > 1) {
      g.forEach((f, i) => {
        const im = document.createElement('img');
        im.src = f.url; im.alt = f.warna || ''; im.title = f.warna || '';
        if (i === idx) im.className = 'on';
        im.onclick = () => { idx = i; gambarFoto(); };
        t.appendChild(im);
      });
    }
  }

  function gambarOpsi() {
    const u = document.getElementById('m-ukuran'); u.innerHTML = '';
    uniq(p.varian, v => v.ukuran).forEach(x => {
      const s = stokUkuran(x);
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'pil' + (x === ukuran ? ' on' : '') + (s < 1 ? ' habis' : '');
      b.disabled = s < 1;
      b.innerHTML = esc(x) + ' <small>(' + s + ')</small>';
      b.onclick = () => { ukuran = x; qty = 1; segarkan(); };
      u.appendChild(b);
    });
    const w = document.getElementById('m-warna'); w.innerHTML = '';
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
    gambarFoto(); gambarOpsi();
    const v = ukuran && warna ? cari() : null;
    const info = document.getElementById('m-info');
    const simpan = document.getElementById('m-simpan');
    document.getElementById('m-qty').textContent = qty;
    if (!ukuran || !warna) { info.textContent = 'Pilih ukuran dan warna.'; simpan.disabled = true; return; }
    if (!v) { info.textContent = 'Kombinasi ini tidak tersedia.'; simpan.disabled = true; return; }
    if (v.stok < 1) { info.textContent = 'Stok habis.'; simpan.disabled = true; return; }
    info.textContent = 'Stok tersedia: ' + v.stok;
    simpan.disabled = false;
  }

  function buka(produk) {
    p = produk; ukuran = null; warna = null; qty = 1; idx = 0;
    document.getElementById('m-nama').textContent = p.nama;
    document.getElementById('m-harga').textContent = rupiah(p.harga_efektif);
    modal.hidden = false; segarkan();
  }
  const tutup = () => { modal.hidden = true; };

  document.querySelectorAll('[data-produk]').forEach(el =>
    el.addEventListener('click', () => buka(JSON.parse(el.dataset.produk))));
  document.getElementById('m-tutup').onclick = tutup;
  modal.addEventListener('click', e => { if (e.target === modal) tutup(); });
  document.getElementById('m-kurang').onclick = () => { if (qty > 1) { qty--; segarkan(); } };
  document.getElementById('m-tambah').onclick = () => {
    const v = ukuran && warna ? cari() : null;
    if (v && qty < v.stok) { qty++; segarkan(); }
  };
  document.getElementById('m-simpan').onclick = async () => {
    const v = cari(); if (!v) return;
    const r = await api('/keranjang', 'POST', {produk_id: p.id, varian_id: v.id, qty: qty});
    if (r.ok) { setBadge(r.data.jumlah); toast('Ditambahkan ke keranjang'); tutup(); }
    else toast(r.data.pesan || 'Gagal menambahkan', true);
  };
})();
</script>
@endpush
