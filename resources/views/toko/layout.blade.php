<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>{{ ($konten['seo_title']??null)?:'Auctora Collection' }}</title>@if(!empty($konten['seo_description']))<meta name="description" content="{{ $konten['seo_description'] }}">@endif
<link rel="stylesheet" href="{{ asset('css/auctora-store.css') }}"></head>
<body><div class="announcement">{{ ($konten['promo']??null)?:'AUCTORA COLLECTION · MODERN FASHION' }}</div>
<header class="store-header"><a class="brand" href="/toko">{{ ($konten['brand']??null)?:'AUCTORA COLLECTION' }}</a><nav aria-label="Navigasi toko"><a href="/toko">Koleksi</a><a href="/toko/info/tentang">Tentang Kami</a><a href="/toko/info/cara_belanja">Cara Belanja</a><a href="/toko/lacak">Lacak Pesanan</a><a href="/login">Masuk</a></nav></header>
<main>@yield('isi')</main>
<footer><div><strong>{{ ($konten['brand']??null)?:'AUCTORA COLLECTION' }}</strong><p>Modern fashion, timeless elegance.</p></div><nav><a href="/toko">Koleksi</a><a href="/toko/info/tentang">Tentang Kami</a><a href="/toko/info/cara_belanja">Cara Belanja</a><a href="/toko/lacak">Lacak Pesanan</a></nav><small>© {{ date('Y') }} Auctora Collection</small></footer>
@if(!request()->is('toko/checkout*','toko/pembayaran*') && !empty($konten['wa']) && preg_match('/^[0-9]{8,16}$/',$konten['wa']))<a class="wa" href="https://wa.me/{{ $konten['wa'] }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>@endif</body></html>
