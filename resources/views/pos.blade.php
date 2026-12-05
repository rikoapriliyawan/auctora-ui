@extends('layout')
@section('judul', 'Pesanan Baru')
@section('isi')
<h1>Pesanan Baru</h1>

@if(session('struk'))
  @php($s = session('struk'))
  <div class="notif sukses">
    Pesanan <b>{{ substr($s['pesanan']['id'], 0, 8) }}</b> berhasil dibuat.
    Total <b>Rp {{ number_format($s['pesanan']['total'], 0, ',', '.') }}</b>.
    Pembayaran tercatat dengan status <b>menunggu konfirmasi pemilik</b>.
  </div>
@endif

@if($galatMuat)<div class="notif galat">{{ $galatMuat }}</div>@endif

<form method="POST" action="{{ route('pos.simpan') }}" class="kartu">
  @csrf
  <label>Pelanggan (username TikTok, boleh kosong)
    <input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" maxlength="100">
  </label>
  <table>
    <thead><tr><th>Barang</th><th class="kn">Harga</th><th class="kn">Stok</th><th>Jumlah</th></tr></thead>
    <tbody>
    @forelse($barang as $b)
      <tr>
        <td>{{ $b['nama'] }}</td>
        <td class="kn">Rp {{ number_format($b['harga'], 0, ',', '.') }}</td>
        <td class="kn">{{ $b['stok'] }}</td>
        <td><input type="number" min="0" name="jumlah[{{ $b['id'] }}]" value="{{ old('jumlah.'.$b['id'], 0) }}" data-harga="{{ $b['harga'] }}" @disabled($b['stok'] < 1)></td>
      </tr>
    @empty
      <tr><td colspan="4" class="redup">Daftar barang tidak tersedia.</td></tr>
    @endforelse
    </tbody>
  </table>
  <div class="total">Total: <span id="total">Rp 0</span></div>
  <button type="submit">Simpan pesanan</button>
</form>

<script>
function hitung() {
  var total = 0;
  document.querySelectorAll('input[data-harga]').forEach(function (i) {
    total += (parseInt(i.value) || 0) * parseInt(i.dataset.harga);
  });
  document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
document.querySelectorAll('input[data-harga]').forEach(function (i) { i.addEventListener('input', hitung); });
hitung();
</script>
@endsection
