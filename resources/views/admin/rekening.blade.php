@extends('admin._layout')
@section('judul', 'Rekening Bank')
@section('isi')
<div class="kepala"><h1>Rekening Bank</h1></div>
@if(! empty($galat))
<div class="bad">{{ $galat }}</div>
@endif
<p class="kecil">Rekening aktif tampil di halaman pesanan untuk transfer manual.</p>

<form method="POST" action="{{ route('admin.rekening.simpan') }}" class="panel inline">
  @csrf
  <div><label class="fl" for="r-bank">Bank</label><input class="in" id="r-bank" name="bank" maxlength="50" required value="{{ old('bank') }}"></div>
  <div><label class="fl" for="r-nomor">Nomor rekening</label><input class="in" id="r-nomor" name="nomor" maxlength="30" required value="{{ old('nomor') }}"></div>
  <div><label class="fl" for="r-nama">Atas nama</label><input class="in" id="r-nama" name="atas_nama" maxlength="100" required value="{{ old('atas_nama') }}"></div>
  <input type="hidden" name="aktif" value="1">
  <button type="submit" class="btn">Tambah</button>
</form>

@forelse($rekening as $r)
<details class="kartu">
  <summary><b>{{ $r['bank'] }}</b> <span>{{ $r['nomor'] }}</span> <span class="kecil">a.n. {{ $r['atas_nama'] }}</span> <span class="pil {{ $r['aktif'] ? '' : 'off' }}">{{ $r['aktif'] ? 'Aktif' : 'Nonaktif' }}</span></summary>
  <form method="POST" action="{{ route('admin.rekening.perbarui', $r['id']) }}" class="inline" style="margin-top:12px">
    @csrf
    <div><input class="in" name="bank" maxlength="50" required value="{{ $r['bank'] }}"></div>
    <div><input class="in" name="nomor" maxlength="30" required value="{{ $r['nomor'] }}"></div>
    <div><input class="in" name="atas_nama" maxlength="100" required value="{{ $r['atas_nama'] }}"></div>
    <label class="kecil"><input type="checkbox" name="aktif" value="1" @checked($r['aktif'])> Aktif</label>
    <button type="submit" class="btn">Simpan</button>
  </form>
  <form method="POST" action="{{ route('admin.rekening.hapus', $r['id']) }}" style="margin-top:8px" onsubmit="return confirm('Hapus rekening ini?')">
    @csrf @method('DELETE')
    <button type="submit" class="link bad">Hapus rekening</button>
  </form>
</details>
@empty
<div class="kosong">Belum ada rekening.</div>
@endforelse
@endsection
