<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul') · Admin Auctora</title>
<style>
:root{--ink:#1c1b1a;--muted:#77726b;--line:#e8e4dd;--bg:#f6f3ee;--aksen:#8a5a44;--bad:#b3261e;--ok:#1f7a4d}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:var(--bg);color:var(--ink)}
a{color:inherit;text-decoration:none}
.shell{display:grid;grid-template-columns:210px 1fr;min-height:100vh}
aside{background:#1c1b1a;color:#fff;padding:18px 12px;display:flex;flex-direction:column;gap:4px}
aside .logo{font-weight:700;letter-spacing:.08em;margin:0 8px 14px}
aside a,aside button{display:block;padding:9px 12px;border-radius:8px;color:#ddd;background:none;border:0;font:inherit;text-align:left;width:100%;cursor:pointer}
aside a.on{background:var(--aksen);color:#fff}
aside .sp{flex:1}
main{padding:22px;min-width:0}
@media(max-width:760px){.shell{grid-template-columns:1fr}aside{flex-direction:row;flex-wrap:wrap}aside .sp{display:none}aside a,aside button{width:auto}}
h1{font-size:1.35rem;margin:0}
.kepala{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap}
.btn,button.btn{display:inline-block;background:var(--aksen);color:#fff;border:0;border-radius:8px;padding:9px 16px;font:inherit;cursor:pointer}
.btn.abu{background:#fff;color:var(--ink);border:1px solid var(--line)}
.btn.merah{background:var(--bad)}
.link{background:none;border:0;padding:0;font:inherit;cursor:pointer;text-decoration:underline;color:var(--aksen)}
.link.bad{color:var(--bad)}
.ok,.bad{padding:10px 14px;border-radius:8px;margin-bottom:12px;font-size:.92rem}
.ok{background:#e6f4ec;color:var(--ok)}
.bad{background:#fdecea;color:var(--bad)}
.panel,.kartu{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px;margin-bottom:14px}
.kartu summary{cursor:pointer;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.tbl{overflow-x:auto;background:#fff;border:1px solid var(--line);border-radius:12px}
table{width:100%;border-collapse:collapse;font-size:.92rem}
th,td{padding:10px 12px;border-bottom:1px solid var(--line);text-align:left;vertical-align:middle}
th{color:var(--muted);font-weight:600;font-size:.8rem;text-transform:uppercase;letter-spacing:.04em}
tr:last-child td{border-bottom:0}
.kosong{padding:24px;text-align:center;color:var(--muted)}
.kecil{color:var(--muted);font-size:.85rem}
.pil{display:inline-block;padding:2px 10px;border-radius:99px;background:#efe6dc;font-size:.8rem}
.pil.off{background:#eee;color:var(--muted)}
.thumb{width:44px;height:44px;border-radius:8px;object-fit:cover;background:#e9dfd3;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-weight:700}
label.fl{display:block;font-size:.85rem;color:var(--muted);margin:12px 0 4px}
.in{width:100%;padding:9px 11px;border:1px solid var(--line);border-radius:8px;font:inherit;background:#fff}
.baris2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.baris3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
@media(max-width:600px){.baris2,.baris3{grid-template-columns:1fr}}
.inline{display:flex;gap:8px;align-items:end;flex-wrap:wrap}
.inline>div{flex:1;min-width:140px}
.sw{display:inline-block;width:16px;height:16px;border-radius:50%;border:1px solid #bbb;vertical-align:middle}
.rb{display:flex;justify-content:space-between;gap:10px;padding:4px 0}
.tl{list-style:none;margin:8px 0 0;padding:0 0 0 14px;border-left:2px solid var(--line)}
.tl li{padding:0 0 8px 8px}
.tl small{color:var(--muted);display:block}
.overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:50;padding:16px}
.overlay[hidden]{display:none}
.kotak{background:#fff;border-radius:14px;padding:20px;width:100%;max-width:440px;max-height:92vh;overflow:auto}
.chip{display:inline-block;margin:0 6px 6px 0;padding:6px 12px;border:1px solid var(--line);border-radius:99px;background:#fff;font:inherit;cursor:pointer}
.chip.on{background:var(--ink);color:#fff;border-color:var(--ink)}
.pre{display:inline-flex;align-items:center;gap:6px;margin:0 6px 6px 0;padding:4px 10px;border:1px solid var(--line);border-radius:99px;background:#fff;font:inherit;cursor:pointer;font-size:.85rem}
</style>
</head>
<body>
<div class="shell">
<aside>
  <div class="logo">AUCTORA<br><small style="font-weight:400;letter-spacing:0">Admin</small></div>
  @php
    $menu = [['admin.dasbor', 'Dasbor'], ['admin.pesanan', 'Pesanan'], ['admin.produk', 'Produk'], ['admin.kategori', 'Kategori'], ['admin.tarif', 'Ongkos Kirim'], ['admin.rekening', 'Rekening Bank']];
  @endphp
  @foreach($menu as [$rute, $teks])
    <a href="{{ route($rute) }}" class="{{ request()->routeIs($rute.'*') ? 'on' : '' }}">{{ $teks }}</a>
  @endforeach
  <a href="{{ route('admin.halaman', 'tentang-kami') }}" class="{{ request()->is('admin/halaman/tentang-kami') ? 'on' : '' }}">Tentang Kami</a>
  <a href="{{ route('admin.halaman', 'cara-belanja') }}" class="{{ request()->is('admin/halaman/cara-belanja') ? 'on' : '' }}">Cara Belanja</a>
  <div class="sp"></div>
  <a href="/toko" target="_blank">Lihat toko</a>
  <a href="/transaksi">Transaksi POS</a>
  <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
</aside>
<main>
  @if(session('ok'))
  <div class="ok">{{ session('ok') }}</div>
  @endif
  @if(session('galat'))
  <div class="bad">{{ session('galat') }}</div>
  @endif
  @if($errors->any())
  <div class="bad">
    @foreach($errors->all() as $e)
    {{ $e }}<br>
    @endforeach
  </div>
  @endif
  @yield('isi')
</main>
</div>
@stack('skrip')
</body>
</html>
