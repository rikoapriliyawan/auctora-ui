@extends('layout')
@section('judul', 'Akses ditolak')
@section('isi')
<div class="kartu">
  <h1>403 &middot; Akses ditolak</h1>
  <p>{{ $exception->getMessage() ?: 'Anda tidak berhak membuka halaman ini.' }}</p>
  <p><a href="{{ url('/') }}">Kembali ke beranda</a></p>
</div>
@endsection
