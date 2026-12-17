@extends('layout')
@section('judul','Ongkos Kirim')
@section('isi')
<h1>Ongkos Kirim</h1><a href="/admin">Admin katalog</a>
@foreach(array_merge([['id'=>null,'kota'=>'','kurir'=>'','tarif_per_kg'=>0,'aktif'=>true]],$tarif) as $t)<div class="kartu"><form method="post" action="/admin/ongkos-kirim{{ $t['id']?'/'.$t['id']:'' }}">@csrf<label>Kota<input required name="kota" value="{{ $t['kota'] }}"></label><label>Kurir<input required name="kurir" value="{{ $t['kurir'] }}"></label><label>Tarif/kg<input required type="number" min="0" name="tarif_per_kg" value="{{ $t['tarif_per_kg'] }}"></label><label><input type="checkbox" name="aktif" value="1" @checked($t['aktif'])> Aktif</label><button>Simpan</button></form>@if($t['id'])<form method="post" action="/admin/ongkos-kirim/{{ $t['id'] }}">@csrf @method('DELETE')<button>Hapus</button></form>@endif</div>@endforeach
@endsection
