@extends('admin._layout')
@section('judul', $nama)
@section('isi')
<link rel="stylesheet" href="https://unpkg.com/trix@2.1.8/dist/trix.css">
<style>
trix-editor{min-height:280px;background:#fff;border:1px solid var(--line);border-radius:8px}
.trix-button-group--file-tools{display:none}
</style>
<div class="kepala">
  <h1>{{ $nama }}</h1>
  <a class="btn abu" target="_blank" href="{{ $slug === 'tentang-kami' ? route('tentang') : route('cara') }}">Lihat halaman</a>
</div>

<form method="POST" action="{{ route('admin.halaman.simpan', $slug) }}" enctype="multipart/form-data">
  @csrf
  <div class="panel">
    <label class="fl" for="judul">Judul halaman</label>
    <input class="in" id="judul" name="judul" maxlength="120" required value="{{ old('judul', $h['judul']) }}">

    <label class="fl" for="gambar">Banner (JPG, PNG, atau WebP, maks. 1,8 MB)</label>
    @if(! empty($h['banner']))
    <div style="margin-bottom:8px">
      <img src="{{ $h['banner'] }}" alt="" style="max-width:100%;max-height:160px;border-radius:8px;display:block">
      <label class="kecil"><input type="checkbox" name="hapus_gambar" value="1"> Hapus banner saat ini</label>
    </div>
    @endif
    <input class="in" type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp">

    <label class="fl">Isi halaman</label>
    <input id="konten" type="hidden" name="konten" value="{{ old('konten', $h['konten']) }}">
    <trix-editor input="konten"></trix-editor>
    <p class="kecil">Format yang didukung: tebal, miring, coret, judul, daftar, kutipan, dan tautan. Gambar di dalam isi tidak didukung.</p>
  </div>
  <button type="submit" class="btn">Simpan Halaman</button>
</form>
@endsection

@push('skrip')
<script src="https://unpkg.com/trix@2.1.8/dist/trix.umd.min.js"></script>
<script>
document.addEventListener('trix-file-accept', function (e) { e.preventDefault(); });
</script>
@endpush
