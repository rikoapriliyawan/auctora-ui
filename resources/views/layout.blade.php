<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul', 'Auctora Collection')</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,"Segoe UI",Arial,sans-serif;background:#f4f5f7;color:#1f2430}
.atas{display:flex;align-items:center;gap:24px;padding:12px 24px;background:#1f2430;color:#fff;flex-wrap:wrap}
.merek{font-weight:700;letter-spacing:.3px}
.atas nav{display:flex;gap:4px;flex:1}
.atas nav a{color:#cfd3dc;text-decoration:none;padding:8px 12px;border-radius:6px}
.atas nav a.aktif,.atas nav a:hover{background:#343b4d;color:#fff}
.pengguna{display:flex;align-items:center;gap:12px}
.lencana{background:#3b82f6;color:#fff;padding:2px 8px;border-radius:10px;font-size:12px}
main{max-width:960px;margin:24px auto;padding:0 16px}
h1{margin:0 0 16px;font-size:22px}
.kartu{background:#fff;border-radius:10px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.08);margin-bottom:16px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px 8px;border-bottom:1px solid #e6e8ee;text-align:left}
th{font-size:13px;color:#5b6475}
.kn{text-align:right}
label{display:block;font-size:14px;margin-bottom:12px}
input{display:block;width:100%;padding:9px 10px;border:1px solid #c9cdd6;border-radius:6px;font-size:15px;margin-top:4px}
td input{width:100px;margin:0}
button,.tombol{background:#2563eb;color:#fff;border:0;padding:9px 16px;border-radius:6px;font-size:15px;cursor:pointer;text-decoration:none;display:inline-block}
button.kecil{padding:6px 12px;font-size:13px;background:#4b5468}
.notif{padding:12px 16px;border-radius:8px;margin-bottom:16px}
.galat{background:#fde8e8;color:#9b1c1c;border:1px solid #f5b5b5}
.sukses{background:#e3f6e8;color:#14632b;border:1px solid #a6dcb4}
.badge{padding:3px 10px;border-radius:10px;font-size:12px;font-weight:600;white-space:nowrap}
.hijau{background:#e3f6e8;color:#14632b}
.kuning{background:#fff4d6;color:#8a5a00}
.abu{background:#e9ebf0;color:#4b5468}
.baris{display:flex;gap:12px;align-items:end;flex-wrap:wrap}
.baris label{margin:0}
.total{font-size:20px;font-weight:700;margin:16px 0}
.login{max-width:380px;margin:64px auto}
.redup{color:#5b6475;font-size:14px}
</style>
</head>
<body>
@if(session('pengguna'))
<header class="atas">
  <div class="merek">Auctora Collection</div>
  <nav>
    <a href="{{ route('pos.baru') }}" class="{{ request()->routeIs('pos.*') ? 'aktif' : '' }}">Pesanan Baru</a>
    @if(session('pengguna.role') === 'pemilik')
      <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'aktif' : '' }}">Buku Transaksi</a>
      <a href="/admin/rekening-bank">Rekening Bank</a>
      <a href="{{ route('stok.index') }}" class="{{ request()->routeIs('stok.*') ? 'aktif' : '' }}">Kelola Stok</a>
    @endif
  </nav>
  <div class="pengguna">
    <span>{{ session('pengguna.nama') }} <span class="lencana">{{ session('pengguna.role') }}</span></span>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="kecil" type="submit">Keluar</button></form>
  </div>
</header>
@endif
<main>
  @if(session('galat'))<div class="notif galat" role="alert">{{ session('galat') }}</div>@endif
  @if(session('sukses'))<div class="notif sukses">{{ session('sukses') }}</div>@endif
  @yield('isi')
</main>
</body>
</html>
