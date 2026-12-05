@extends('layout')
@section('judul', 'Kelola Stok')
@section('isi')
<h1>Kelola Stok</h1>

@if($galat)<div class="notif galat">{{ $galat }}</div>@endif

<div class="kartu">
<table>
  <thead><tr><th>Barang</th><th class="kn">Harga</th><th class="kn">Stok</th><th>Ubah stok</th></tr></thead>
  <tbody>
  @forelse($barang as $b)
    <tr>
      <td>{{ $b['nama'] }}</td>
      <td class="kn">Rp {{ number_format($b['harga'], 0, ',', '.') }}</td>
      <td class="kn">{{ $b['stok'] }}</td>
      <td>
        <form method="POST" action="{{ route('stok.update', $b['id']) }}" class="baris">
          @csrf
          <input type="number" name="stok" min="0" value="{{ $b['stok'] }}" required>
          <button class="kecil" type="submit">Simpan</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="4" class="redup">Daftar barang tidak tersedia.</td></tr>
  @endforelse
  </tbody>
</table>
</div>
@endsection
