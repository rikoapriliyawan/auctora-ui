@extends('toko.layout')
@section('isi')
<h1>{{ $slug==='tentang'?'Tentang Kami':'Cara Belanja' }}</h1>
@if(array_key_exists($slug.'_html',$konten??[]))<article style="white-space:normal">{!! \App\Support\KontenHtml::aman($konten[$slug.'_html']) !!}</article>@else<article>{{ $konten[$slug]??'Konten belum tersedia.' }}</article>@endif
@endsection
