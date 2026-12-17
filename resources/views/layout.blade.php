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

body.owner{background:#f5f5f4}.owner .atas{position:fixed;inset:0 auto 0 0;width:244px;display:flex;flex-direction:column;align-items:stretch;gap:16px;padding:26px 16px;background:#171717;overflow-y:auto;z-index:10}.owner .merek{color:#e6c88a;font-size:19px;letter-spacing:.6px;padding:8px}.owner .atas nav{display:flex;flex-direction:column;gap:4px;flex:1}.owner .atas nav a{padding:11px 12px}.owner .atas nav a.aktif,.owner .atas nav a:hover{background:#34302a;color:#f4d79b}.owner .pengguna{flex-wrap:wrap;border-top:1px solid #444;padding-top:15px}.owner main{max-width:none;margin:0 0 0 244px;padding:32px;min-width:0}.owner h1{font-size:28px}.owner h2{font-size:18px}.owner .kartu{border:1px solid #e5e2dc;box-shadow:0 2px 8px #00000008;border-radius:12px}.owner button,.owner .tombol{background:#292522;color:#fff}.owner button.kecil{background:#544a3a}.owner a:not(.tombol){color:#765b2b}.owner .atas a{color:#d6d3d1!important}.owner input[type=checkbox]{display:inline-block;width:auto;margin-right:6px}.owner input[type=color]{max-width:90px}.owner input[type=hidden]{display:none}.owner select,.owner textarea{display:block;width:100%;font:inherit;border:1px solid #c9cdd6;border-radius:6px;padding:9px;margin-top:4px}.owner textarea{min-height:90px}.owner [hidden]{display:none!important}.owner .kartu:has(table){overflow-x:auto}.admin-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px}.admin-heading small,.metric small{color:#806328;letter-spacing:1px;font-weight:600}.metric-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px}.metric strong{display:block;font-size:clamp(20px,2.4vw,30px);margin:12px 0;overflow-wrap:anywhere}.metric span{font-size:12px;color:#6b7280}.dashboard-grid{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:16px}.stock-row{display:flex;justify-content:space-between;gap:12px;border-bottom:1px solid #eee;padding:10px 0}.table-scroll{overflow-x:auto}.admin-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px}.admin-tabs a{padding:8px 14px;background:white;border:1px solid #ddd;border-radius:8px;text-decoration:none}.admin-tabs a.aktif{background:#eee3cb;font-weight:bold}.owner details>summary{cursor:pointer;font-weight:600;padding:10px 0}.owner .admin-nav-label{font-size:11px;letter-spacing:1px;color:#aaa;padding:12px 12px 2px}.owner trix-editor{min-height:150px;background:white}.owner trix-toolbar button{background:transparent;color:#222}.owner trix-toolbar [data-trix-button-group=file-tools],.owner trix-toolbar [data-trix-attribute=href]{display:none}
@media(max-width:900px){.dashboard-grid{grid-template-columns:1fr}.owner .atas{position:static;width:auto}.owner .atas nav{flex-direction:row;flex-wrap:wrap}.owner .admin-nav-label{display:none}.owner main{margin:0;padding:18px}.owner .pengguna{border:0;padding:0}.owner .atas{gap:8px;padding:14px}.owner h1{font-size:24px}}

/* Sidebar layout fix */
.owner .atas {
    flex-wrap: nowrap;
    overflow-x: hidden;
    overflow-y: auto;
    align-items: stretch;
    scrollbar-width: thin;
    scrollbar-color: #554b39 #171717;
}

.owner .merek {
    flex-shrink: 0;
    width: 100%;
    font-size: 18px;
    line-height: 1.5;
}

.owner .atas nav {
    display: flex;
    flex-direction: column;
    flex-wrap: nowrap;
    flex: 0 0 auto;
    width: 100%;
    min-width: 0;
    gap: 4px;
}

.owner .atas nav a {
    display: block;
    width: 100%;
    white-space: normal;
    overflow-wrap: anywhere;
    font-size: 14px;
    padding: 11px 12px;
    transition: background .2s, color .2s;
}

.owner .atas nav a.aktif {
    background: #34302a;
    color: #e6c88a !important;
    box-shadow: inset 3px 0 #d4af37;
}

.owner .atas nav a:hover {
    color: #e6c88a !important;
}

.owner .admin-nav-label {
    flex-shrink: 0;
    margin-top: 8px;
    font-size: 10px;
}

.owner .pengguna {
    flex-shrink: 0;
    margin-top: auto;
    width: 100%;
    min-width: 0;
    overflow-wrap: anywhere;
}

.owner .lencana {
    background: #55452b;
    color: #f4d79b;
}

.owner main {
    width: calc(100% - 244px);
    overflow-x: hidden;
}

@media(max-width:900px) {
    .owner .atas {
        position: static;
        width: 100%;
        overflow: visible;
    }

    .owner .atas nav {
        flex-direction: row;
        flex-wrap: wrap;
    }

    .owner .atas nav a {
        width: auto;
        font-size: 13px;
    }

    .owner main {
        width: 100%;
        margin: 0;
        padding: 18px;
    }
}


/* Admin button spacing fix */
.owner main form + form {
    margin-top: 12px;
}

.owner main form + button,
.owner main button + form {
    margin-top: 12px;
}

.owner main button + button,
.owner main .tombol + .tombol {
    margin-left: 8px;
}

.owner main button,
.owner main .tombol {
    border-radius: 8px;
    transition: background .2s, box-shadow .2s;
}

.owner main button:hover,
.owner main .tombol:hover {
    box-shadow: 0 3px 8px rgba(0,0,0,.12);
}

.owner main form:has(input[name="_method"][value="DELETE"]) button[type="submit"] {
    background: #b91c1c;
    color: #ffffff;
}

.owner main form:has(input[name="_method"][value="DELETE"]) button[type="submit"]:hover {
    background: #991b1b;
}

.owner main .baris {
    gap: 12px;
}

.owner main .baris form {
    margin: 0;
}

.owner main trix-toolbar button {
    margin: 0;
    border-radius: 0;
    box-shadow: none;
}

</style>
</head>
<body class="{{ session('pengguna.role')==='pemilik'?'owner':'' }}">
@if(session('pengguna'))
<header class="atas">
  <div class="merek">Auctora Collection</div>
  <nav>
    @if(session('pengguna.role') === 'pemilik')
      <span class="admin-nav-label">RINGKASAN</span>
      <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard')?'aktif':'' }}">Dashboard</a>
      <span class="admin-nav-label">PENJUALAN</span>
      <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*')?'aktif':'' }}">Buku Transaksi</a>
      <a href="{{ route('pos.baru') }}" class="{{ request()->routeIs('pos.*')?'aktif':'' }}">Pesanan Baru POS</a>
      <span class="admin-nav-label">KATALOG</span>
      <a href="/admin?bagian=produk" class="{{ request()->is('admin') && request('bagian','produk')==='produk'?'aktif':'' }}">Produk &amp; Varian</a>
      <a href="/admin?bagian=kategori" class="{{ request()->is('admin') && request('bagian')==='kategori'?'aktif':'' }}">Kategori</a>
      <a href="/stok" class="{{ request()->routeIs('stok.*')?'aktif':'' }}">Kelola Stok</a>
      <span class="admin-nav-label">PENGATURAN</span>
      <a href="/admin/pengiriman" class="{{ request()->is('admin/pengiriman*')?'aktif':'' }}">Pengiriman</a>
      <a href="/admin/ongkos-kirim" class="{{ request()->is('admin/ongkos-kirim')?'aktif':'' }}">Ongkos Kirim</a>
      <a href="/admin/rekening-bank" class="{{ request()->is('admin/rekening-bank')?'aktif':'' }}">Rekening Bank</a>
      <a href="/admin?bagian=konten" class="{{ request()->is('admin') && request('bagian')==='konten'?'aktif':'' }}">CMS &amp; Pengaturan</a>
      <a href="/toko">Lihat Storefront ↗</a>
    @else
      <a href="{{ route('pos.baru') }}" class="{{ request()->routeIs('pos.*')?'aktif':'' }}">Pesanan Baru</a>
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
  @if($errors->any())<div class="notif galat" role="alert">{{ $errors->first() }}</div>@endif
  @yield('isi')
</main>
</body>
</html>
