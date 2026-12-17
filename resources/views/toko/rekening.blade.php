@extends('layout')
@section('judul','Rekening Bank')
@section('isi')
<h1>Rekening Bank</h1><p><a href="/admin">Kembali ke admin</a> · <a href="/transaksi">Buku transaksi</a></p>
@foreach(array_merge([['id'=>null,'nama_bank'=>'','nomor_rekening'=>'','atas_nama'=>'','aktif'=>true]],$bank) as $b)
<div class="kartu"><h2>{{ $b['id']?$b['nama_bank']:'Tambah rekening' }}</h2>
<form method="post" action="{{ '/admin/rekening-bank'.($b['id']?'/'.$b['id']:'') }}">@csrf
<label>Nama bank<input name="nama_bank" required maxlength="60" value="{{ $b['nama_bank'] }}"></label>
<label>Nomor rekening<input name="nomor_rekening" inputmode="numeric" pattern="[0-9]{5,40}" required value="{{ $b['nomor_rekening'] }}"></label>
<label>Atas nama<input name="atas_nama" required maxlength="100" value="{{ $b['atas_nama'] }}"></label>
<label><input style="width:auto;display:inline" type="checkbox" name="aktif" value="1" @checked($b['aktif'])> Aktif</label><button>Simpan rekening</button></form>
@if($b['id']&&$b['aktif'])<form method="post" action="/admin/rekening-bank/{{ $b['id'] }}">@csrf @method('DELETE')<button class="kecil">Nonaktifkan</button></form>@endif</div>
@endforeach
@endsection
