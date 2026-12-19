<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('judul') · Auctora Collection</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Assistant:wght@400;600;700&display=swap" rel="stylesheet">
@stack('kepala')
<style>
:root{--ink:#121212;--muted:#6b6b6b;--line:#e6e6e6;--bg:#fff;--soft:#f5f5f3;--aksen:#1f3d36;--aksen2:#14291f;--bad:#b3261e}
*{box-sizing:border-box}
body{margin:0;font-family:'Assistant',system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:var(--bg);color:var(--ink);line-height:1.5}
a{color:inherit;text-decoration:none}
button{font:inherit;cursor:pointer}
.umum{background:var(--aksen);color:#fff;text-align:center;font-size:.85rem;padding:8px 12px;letter-spacing:.02em}
header{position:sticky;top:0;z-index:20;background:#fff;border-bottom:1px solid var(--line)}
.bar{max-width:1200px;margin:0 auto;padding:12px 20px;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px}
.logo{font-size:1.5rem;font-weight:700;letter-spacing:.2em;text-align:center}
.nav{display:flex;gap:24px;font-size:.95rem}
.nav a:hover{text-decoration:underline;text-underline-offset:5px}
.ikon{display:flex;justify-content:flex-end;align-items:center;gap:18px}
.ikon button,.ikon a{background:none;border:0;padding:0;color:var(--ink);display:flex;align-items:center;position:relative}
.ikon svg,.menu-btn svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.badge{position:absolute;top:-8px;right:-10px;min-width:18px;height:18px;padding:0 5px;border-radius:99px;background:var(--aksen);color:#fff;font-size:.7rem;line-height:18px;text-align:center}
.menu-btn{display:none;background:none;border:0;padding:0;color:var(--ink)}
#cari{display:none;border-top:1px solid var(--line);background:#fff}
#cari.buka{display:block}
#cari form{max-width:700px;margin:0 auto;padding:12px 20px;display:flex;gap:8px}
#cari input{flex:1;padding:11px 14px;border:1px solid var(--line);border-radius:4px;font:inherit}
main{max-width:1200px;margin:0 auto;padding:28px 20px 40px}
h1{font-size:1.6rem;margin:0 0 16px}
.filter{display:flex;gap:8px;margin-bottom:14px}
.filter input{flex:1;padding:11px 14px;border:1px solid var(--line);border-radius:4px;font:inherit}
.filter button,.utama{background:var(--aksen);color:#fff;border:1px solid var(--aksen);border-radius:4px;padding:12px 20px;font-weight:600;display:inline-block;text-align:center}
.utama:hover,.filter button:hover{background:var(--aksen2)}
.utama:disabled{background:#c8c8c4;border-color:#c8c8c4;cursor:not-allowed}
.sekunder{background:#fff;color:var(--ink);border:1px solid var(--ink);border-radius:4px;padding:12px 20px;font-weight:600;display:inline-block;text-align:center}
.sekunder:hover{background:var(--soft)}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}
.chip{padding:7px 16px;border:1px solid var(--line);border-radius:99px;background:#fff;font-size:.9rem}
.chip.on{background:var(--ink);color:#fff;border-color:var(--ink)}
.seksi{display:flex;justify-content:space-between;align-items:baseline;margin:0 0 18px}
.seksi h2{font-size:1.4rem;margin:0}
.seksi a{text-decoration:underline;text-underline-offset:4px;font-size:.92rem}
.hero{display:grid;grid-template-columns:1.1fr 1fr;background:var(--soft);margin-bottom:48px;min-height:400px}
.hero .teks{padding:48px;display:flex;flex-direction:column;justify-content:center;gap:14px;align-items:flex-start}
.hero h2{font-size:2.5rem;line-height:1.1;margin:0}
.hero p{margin:0;color:var(--muted);max-width:420px}
.hero .img{background:linear-gradient(135deg,#e9e6df,#cfc8bb) center/cover no-repeat}
.koleksi{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;margin-bottom:48px}
.kk{position:relative;aspect-ratio:4/3;background:linear-gradient(135deg,#e9e6df,#cfc8bb) center/cover no-repeat;display:flex;align-items:flex-end;padding:16px;color:#fff;font-weight:700;font-size:1.15rem;text-shadow:0 1px 8px rgba(0,0,0,.45)}
.kk:hover{filter:brightness(.95)}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:30px 16px}
.pk{display:block}
.pk .gbr{position:relative;aspect-ratio:3/4;background:var(--soft);overflow:hidden}
.pk .gbr img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:opacity .35s}
.pk .gbr .h{opacity:0}
.pk:hover .gbr .h{opacity:1}
.pk .huruf{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:3rem;font-weight:700;color:#c9c5bb}
.tag{position:absolute;top:10px;left:10px;background:var(--aksen);color:#fff;font-size:.72rem;padding:3px 10px;border-radius:99px;z-index:2}
.tag.habis{background:#fff;color:var(--ink);border:1px solid var(--ink)}
.pk .nama{display:block;margin-top:10px;font-weight:600}
.pk:hover .nama{text-decoration:underline;text-underline-offset:4px}
.pk .kat{font-size:.8rem;color:var(--muted)}
.pk .dots{display:flex;gap:4px;margin-top:4px}
.pk .dots i{width:12px;height:12px;border-radius:50%;border:1px solid #ccc;display:inline-block}
.harga{font-weight:700}
.coret{color:var(--muted);text-decoration:line-through;font-weight:400;font-size:.88rem;margin-left:6px}
.kosong,.galat{padding:36px;text-align:center;color:var(--muted)}
.galat{color:var(--bad)}
.label{font-size:.85rem;color:var(--muted);margin:16px 0 6px}
.opsi{display:flex;flex-wrap:wrap;gap:8px}
.pil{border:1px solid var(--line);background:#fff;border-radius:99px;padding:8px 16px;display:flex;align-items:center;gap:6px}
.pil.on{border-color:var(--ink);box-shadow:0 0 0 1px var(--ink)}
.pil.habis{opacity:.45;text-decoration:line-through;cursor:not-allowed}
.pil small{color:var(--muted)}
.pil i{display:inline-block;width:14px;height:14px;border-radius:50%;border:1px solid #bbb}
.info{min-height:20px;font-size:.88rem;color:var(--muted);margin-top:10px}
.qty{display:flex;align-items:center;gap:12px;margin:14px 0}
.qty button{width:36px;height:36px;border:1px solid var(--line);background:#fff;border-radius:4px;font-size:1.1rem}
.baris{display:grid;grid-template-columns:1fr auto;gap:10px;background:#fff;border:1px solid var(--line);border-radius:6px;padding:14px;margin-bottom:10px}
.baris .meta{font-size:.85rem;color:var(--muted)}
.baris .kanan{text-align:right}
.hapus{border:0;background:none;color:var(--bad);font-size:.85rem;margin-top:6px}
.total{display:flex;justify-content:space-between;font-weight:700;font-size:1.1rem;padding:14px 4px}
.toast{position:fixed;left:50%;bottom:90px;transform:translateX(-50%);background:var(--ink);color:#fff;padding:10px 18px;border-radius:99px;opacity:0;pointer-events:none;transition:opacity .25s;z-index:60;font-size:.9rem}
.toast.tampil{opacity:1}
.toast.bad{background:var(--bad)}
.wa{position:fixed;right:16px;bottom:16px;width:54px;height:54px;border-radius:50%;background:#25d366;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.25);z-index:40}
.wa svg{width:28px;height:28px;fill:#fff}
footer{background:var(--soft);margin-top:60px;padding:40px 20px 90px;font-size:.92rem}
.fgrid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr;gap:28px}
.fgrid h4{margin:0 0 10px;font-size:.95rem}
.fgrid a{display:block;padding:3px 0;color:var(--muted)}
.fgrid a:hover{color:var(--ink);text-decoration:underline}
.hak{max-width:1200px;margin:26px auto 0;padding-top:16px;border-top:1px solid var(--line);color:var(--muted);font-size:.82rem}
@media(max-width:900px){.grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:820px){
  .bar{grid-template-columns:auto 1fr auto}
  .menu-btn{display:block}
  .logo{font-size:1.2rem}
  .nav{display:none;position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;gap:0;border-bottom:1px solid var(--line)}
  .nav.buka{display:flex}
  .nav a{padding:14px 20px;border-top:1px solid var(--line)}
  .hero{grid-template-columns:1fr}
  .hero .img{min-height:240px;order:-1}
  .hero .teks{padding:28px 20px}
  .hero h2{font-size:1.9rem}
  .fgrid{grid-template-columns:1fr}
}
@media(max-width:560px){.grid{grid-template-columns:repeat(2,1fr);gap:22px 10px}}
</style>
</head>
<body>
<div class="umum">Belanja langsung dari TikTok LIVE kami · Pantau pesanan lewat nomor WhatsApp</div>
<header>
  <div class="bar">
    <div>
      <button type="button" class="menu-btn" id="menu-btn" aria-label="Menu"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
      <nav class="nav" id="nav">
        <a href="{{ route('toko') }}">Katalog</a>
        <a href="/lacak">Lacak Pesanan</a>
        <a href="/cara-belanja">Cara Belanja</a>
        <a href="/tentang-kami">Tentang Kami</a>
      </nav>
    </div>
    <a class="logo" href="{{ route('toko') }}">AUCTORA</a>
    <div class="ikon">
      <button type="button" id="cari-btn" aria-label="Cari"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></button>
      <a href="{{ route('keranjang') }}" aria-label="Keranjang"><svg viewBox="0 0 24 24"><path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg><span class="badge" id="badge">0</span></a>
    </div>
  </div>
  <div id="cari"><form method="GET" action="{{ route('toko') }}"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..."><button type="submit" class="utama">Cari</button></form></div>
</header>
<main>@yield('isi')</main>
<footer>
  <div class="fgrid">
    <div><b style="letter-spacing:.18em">AUCTORA COLLECTION</b><p style="color:var(--muted);max-width:360px">Toko pakaian yang berjualan lewat TikTok LIVE dan toko online ini.</p></div>
    <div><h4>Belanja</h4><a href="{{ route('toko') }}">Katalog</a><a href="/lacak">Lacak Pesanan</a><a href="/cara-belanja">Cara Belanja</a><a href="/tentang-kami">Tentang Kami</a></div>
    <div><h4>Kontak</h4>
      @if(! View::hasSection('tanpa_wa'))
      <a target="_blank" rel="noopener" href="https://wa.me/{{ env('WA_NOMOR', '6281234567890') }}">WhatsApp</a>
      @endif
      <a href="/login">Masuk Staf</a>
    </div>
  </div>
  <div class="hak">© {{ date('Y') }} Auctora Collection</div>
</footer>
<div class="toast" id="toast"></div>
@if(! View::hasSection('tanpa_wa'))
<a class="wa" href="https://wa.me/{{ env('WA_NOMOR', '6281234567890') }}?text={{ rawurlencode('Halo Auctora Collection, saya mau tanya produk.') }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
  <svg viewBox="0 0 24 24"><path d="M12 3C7 3 3 6.6 3 11c0 2 .8 3.8 2.2 5.2L4 21l4.9-1.5C9.9 19.8 10.9 20 12 20c5 0 9-3.6 9-8.5S17 3 12 3z"/></svg>
</a>
@endif
<script>
window.csrf = document.querySelector('meta[name=csrf-token]').content;
window.rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
window.esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
window.toast = (t, bad) => {
  const el = document.getElementById('toast');
  el.textContent = t; el.className = 'toast tampil' + (bad ? ' bad' : '');
  clearTimeout(window._tt); window._tt = setTimeout(() => el.className = 'toast', 2200);
};
window.setBadge = n => { document.getElementById('badge').textContent = n; };
window.api = async (url, metode, badan) => {
  const r = await fetch(url, {
    method: metode || 'GET',
    headers: {'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':window.csrf},
    body: badan ? JSON.stringify(badan) : undefined
  });
  let d = {}; try { d = await r.json(); } catch (e) {}
  return {ok: r.ok, data: d};
};
document.getElementById('menu-btn').onclick = () => document.getElementById('nav').classList.toggle('buka');
document.getElementById('cari-btn').onclick = () => {
  const c = document.getElementById('cari'); c.classList.toggle('buka');
  if (c.classList.contains('buka')) c.querySelector('input').focus();
};
api('/keranjang/ringkas').then(r => r.ok && setBadge(r.data.jumlah));
</script>
@stack('skrip')
</body>
</html>
