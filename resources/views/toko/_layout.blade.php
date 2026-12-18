<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('judul') · Auctora Collection</title>
<style>
:root{--ink:#1c1b1a;--muted:#77726b;--line:#e8e4dd;--bg:#faf8f4;--aksen:#8a5a44;--aksen2:#6e4533;--bad:#b3261e}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:var(--bg);color:var(--ink)}
a{color:inherit;text-decoration:none}
header{position:sticky;top:0;z-index:20;background:#fff;border-bottom:1px solid var(--line)}
.bar{max-width:1100px;margin:0 auto;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;gap:12px}
.logo{font-weight:700;letter-spacing:.08em;font-size:1.15rem}
.nav{display:flex;flex-wrap:wrap;justify-content:flex-end}
.nav a{margin-left:18px;font-size:.95rem}
.badge{display:inline-block;min-width:20px;padding:1px 6px;border-radius:99px;background:var(--aksen);color:#fff;font-size:.75rem;text-align:center;margin-left:4px}
main{max-width:1100px;margin:0 auto;padding:20px 16px 90px}
h1{font-size:1.4rem;margin:0 0 14px}
button{font:inherit;cursor:pointer}
.filter{display:flex;gap:8px;margin-bottom:12px}
.filter input{flex:1;padding:10px 12px;border:1px solid var(--line);border-radius:8px;font-size:1rem}
.filter button,.utama{background:var(--aksen);color:#fff;border:0;border-radius:8px;padding:10px 16px}
.utama:hover,.filter button:hover{background:var(--aksen2)}
.utama:disabled{background:#c9c2b8;cursor:not-allowed}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}
.chip{padding:6px 14px;border:1px solid var(--line);border-radius:99px;background:#fff;font-size:.9rem}
.chip.on{background:var(--ink);color:#fff;border-color:var(--ink)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:16px}
.kartu{background:#fff;border:1px solid var(--line);border-radius:12px;overflow:hidden;cursor:pointer;display:flex;flex-direction:column}
.kartu:hover{box-shadow:0 4px 16px rgba(0,0,0,.08)}
.foto{aspect-ratio:4/5;background:linear-gradient(135deg,#e9dfd3,#cdb9a5);display:flex;align-items:center;justify-content:center;font-size:3rem;color:#fff;font-weight:700}
.foto img{width:100%;height:100%;object-fit:cover}
.info-kartu{padding:12px;display:flex;flex-direction:column;gap:4px;flex:1}
.nama{font-weight:600}
.kat{font-size:.8rem;color:var(--muted)}
.harga{font-weight:700}
.coret{color:var(--muted);text-decoration:line-through;font-weight:400;font-size:.85rem;margin-left:6px}
.kartu .utama{margin:0 12px 12px}
.kosong,.galat{padding:30px;text-align:center;color:var(--muted)}
.galat{color:var(--bad)}
.overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:50;padding:16px}
.overlay[hidden]{display:none}
.kotak{background:#fff;border-radius:14px;padding:20px;width:100%;max-width:420px;position:relative;max-height:90vh;overflow:auto}
.tutup{position:absolute;top:8px;right:12px;border:0;background:none;font-size:1.6rem;color:var(--muted)}
.label{font-size:.85rem;color:var(--muted);margin:14px 0 6px}
.opsi{display:flex;flex-wrap:wrap;gap:8px}
.pil{border:1px solid var(--line);background:#fff;border-radius:8px;padding:8px 14px;display:flex;align-items:center;gap:6px}
.pil.on{border-color:var(--ink);box-shadow:0 0 0 1px var(--ink)}
.pil i{display:inline-block;width:14px;height:14px;border-radius:50%;border:1px solid #bbb}
.info{min-height:20px;font-size:.85rem;color:var(--muted);margin-top:10px}
.qty{display:flex;align-items:center;gap:12px;margin:14px 0}
.qty button{width:34px;height:34px;border:1px solid var(--line);background:#fff;border-radius:8px;font-size:1.1rem}
.kotak .utama{width:100%}
.baris{display:grid;grid-template-columns:1fr auto;gap:10px;background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px;margin-bottom:10px}
.baris .meta{font-size:.85rem;color:var(--muted)}
.baris .kanan{text-align:right}
.hapus{border:0;background:none;color:var(--bad);font-size:.85rem;margin-top:6px}
.total{display:flex;justify-content:space-between;font-weight:700;font-size:1.1rem;padding:14px 4px}
.toast{position:fixed;left:50%;bottom:90px;transform:translateX(-50%);background:var(--ink);color:#fff;padding:10px 18px;border-radius:99px;opacity:0;pointer-events:none;transition:opacity .25s;z-index:60;font-size:.9rem}
.toast.tampil{opacity:1}
.toast.bad{background:var(--bad)}
.wa{position:fixed;right:16px;bottom:16px;width:56px;height:56px;border-radius:50%;background:#25d366;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.25);z-index:40}
.wa svg{width:28px;height:28px;fill:#fff}
@media(max-width:520px){.grid{grid-template-columns:repeat(2,1fr);gap:10px}.nav a{margin-left:12px}}
</style>
</head>
<body>
<header><div class="bar">
  <a class="logo" href="{{ route('toko') }}">AUCTORA</a>
  <nav class="nav">
    <a href="{{ route('toko') }}">Katalog</a>
    <a href="/lacak">Lacak Pesanan</a>
    <a href="/cara-belanja">Cara Belanja</a>
    <a href="/tentang-kami">Tentang Kami</a>
    <a href="{{ route('keranjang') }}">Keranjang<span class="badge" id="badge">0</span></a>
  </nav>
</div></header>
<main>@yield('isi')</main>
<div class="toast" id="toast"></div>
@if(! View::hasSection('tanpa_wa'))
<a class="wa" href="https://wa.me/{{ env('WA_NOMOR', '6281234567890') }}?text={{ rawurlencode('Halo Auctora Collection, saya mau tanya produk.') }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
  <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.200zm4.500-6.100c-.2-.1-1.500-.7-1.700-.8s-.4-.1-.6.1-.7.8-.8 1-.3.1-.5 0a6.700 6.700 0 0 1-3.300-2.900c-.2-.4.2-.4.700-1.300.1-.1 0-.3 0-.4l-.8-1.800c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.200 5.200 5.200 0 0 0 1.100 2.800 11.900 11.900 0 0 0 4.600 4c2.200.9 2.200.6 2.600.6a2.200 2.200 0 0 0 1.500-1.100 1.800 1.800 0 0 0 .1-1.100c-.1-.1-.3-.2-.6-.3z"/></svg>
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
api('/keranjang/ringkas').then(r => r.ok && setBadge(r.data.jumlah));
</script>
@stack('skrip')
</body>
</html>
