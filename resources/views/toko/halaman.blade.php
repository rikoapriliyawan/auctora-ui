@extends('toko.layout')
@section('isi')
<h1>{{ $slug==='tentang'?'Tentang Kami':'Cara Belanja' }}</h1><article>{{ $konten[$slug]??'Konten belum tersedia.' }}</article>
@endsection
