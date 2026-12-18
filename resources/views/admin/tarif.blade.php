@extends('admin._layout')
@section('judul', 'Ongkos Kirim')
@section('isi')
<div class="kepala"><h1>Ongkos Kirim</h1></div>
@if(! empty($galat))
<div class="bad">{{ $galat }}</div>
@endif
<p class="kecil">Ongkir = tarif per kg × berat total (dibulatkan ke atas, minimal 1 kg). Menyimpan kota dan kurir yang sudah ada akan memperbarui tarifnya.</p>

<form method="POST" action="{{ route('admin.tarif.simpan') }}" class="panel inline">
  @csrf
  <div><label class="fl" for="t-kota">Kota</label><input class="in" id="t-kota" name="kota" maxlength="80" required value="{{ old('kota') }}"></div>
  <div><label class="fl" for="t-kurir">Kurir</label><input class="in" id="t-kurir" name="kurir" maxlength="60" required placeholder="JNE Reguler" value="{{ old('kurir') }}"></div>
  <div><label class="fl" for="t-biaya">Biaya per kg (Rp)</label><input class="in" type="number" min="0" id="t-biaya" name="biaya_per_kg" required value="{{ old('biaya_per_kg') }}"></div>
  <button type="submit" class="btn">Simpan</button>
</form>

<div class="tbl"><table>
<thead><tr><th>Kota</th><th>Kurir</th><th>Per kg</th><th></th></tr></thead>
<tbody>
@forelse($tarif as $t)
<tr>
  <td>{{ $t['kota'] }}</td><td>{{ $t['kurir'] }}</td><td>Rp {{ number_format($t['biaya_per_kg'], 0, ',', '.') }}</td>
  <td>
    <form method="POST" action="{{ route('admin.tarif.hapus', $t['id']) }}" onsubmit="return confirm('Hapus tarif ini?')">
      @csrf @method('DELETE')
      <button type="submit" class="link bad">Hapus</button>
    </form>
  </td>
</tr>
@empty
<tr><td colspan="4" class="kosong">Belum ada tarif.</td></tr>
@endforelse
</tbody></table></div>
@endsection
