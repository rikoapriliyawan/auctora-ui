@extends('toko._layout')
@section('judul', $h['judul'] ?? 'Halaman')
@section('isi')
<style>
.banner{width:100%;max-height:280px;object-fit:cover;border-radius:12px;margin-bottom:16px;display:block}
.isi{background:#fff;border:1px solid var(--line);border-radius:12px;padding:20px;line-height:1.7;overflow-wrap:anywhere}
.isi h1{font-size:1.3rem;margin:.4em 0}
.isi h2{font-size:1.15rem}
.isi blockquote{border-left:3px solid var(--line);margin:.8em 0;padding-left:12px;color:var(--muted)}
.isi pre{background:#f3efe8;padding:10px;border-radius:8px;overflow-x:auto}
.isi a{text-decoration:underline;color:var(--aksen)}
.isi ul,.isi ol{padding-left:22px}
</style>
@if($galat)
<div class="galat">{{ $galat }}</div>
@else
  @if(! empty($h['banner']))
  <img class="banner" src="{{ $h['banner'] }}" alt="">
  @endif
  <h1>{{ $h['judul'] }}</h1>
  <div class="isi">{!! $h['konten'] !!}</div>
@endif
@endsection
