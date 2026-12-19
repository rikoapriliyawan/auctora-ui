@extends('admin._layout')
@section('judul', $produk ? 'Ubah Produk' : 'Produk Baru')
@section('isi')
@php
  $edit = ! empty($produk);
  $isi = fn ($k, $d = '') => old($k, $edit ? ($produk[$k] ?? $d) : $d);
  $aktif = old('aktif') !== null ? old('aktif') === '1' : ($edit ? (bool) ($produk['aktif'] ?? true) : true);
  $awal = old('varian_json') ? (json_decode(old('varian_json'), true) ?: []) : ($produk['varian'] ?? []);
  $aksi = $edit ? route('admin.produk.perbarui', $produk['id']) : route('admin.produk.simpan');
@endphp
<div class="kepala"><h1>{{ $edit ? 'Ubah Produk' : 'Produk Baru' }}</h1><a class="btn abu" href="{{ route('admin.produk') }}">Kembali</a></div>

<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" id="form-produk">
  @csrf
  <div class="panel">
    <label class="fl" for="nama">Nama produk</label>
    <input class="in" id="nama" name="nama" maxlength="120" required value="{{ $isi('nama') }}">

    <label class="fl" for="kategori_id">Kategori</label>
    <select class="in" id="kategori_id" name="kategori_id">
      <option value="">Tanpa kategori</option>
      @foreach($kategori as $k)
      <option value="{{ $k['id'] }}" @selected($isi('kategori_id') === $k['id'])>{{ $k['nama'] }}</option>
      @endforeach
    </select>

    <label class="fl" for="deskripsi">Deskripsi</label>
    <textarea class="in" id="deskripsi" name="deskripsi" rows="3" maxlength="2000">{{ $isi('deskripsi') }}</textarea>

    <div class="baris3">
      <div><label class="fl" for="harga">Harga (Rp)</label><input class="in" type="number" min="1" id="harga" name="harga" required value="{{ $isi('harga') }}"></div>
      <div><label class="fl" for="harga_diskon">Harga diskon (opsional)</label><input class="in" type="number" min="1" id="harga_diskon" name="harga_diskon" value="{{ $isi('harga_diskon') }}"></div>
      <div><label class="fl" for="berat_gram">Berat (gram)</label><input class="in" type="number" min="1" max="50000" id="berat_gram" name="berat_gram" required value="{{ $isi('berat_gram', 400) }}"></div>
    </div>

    <label class="fl" for="gambar">Gambar produk (JPG, PNG, atau WebP, maks. 1,8 MB)</label>
    @if($edit && ! empty($produk['gambar']))
    <div style="margin-bottom:8px"><img class="thumb" style="width:90px;height:90px" src="{{ $produk['gambar'] }}" alt="">
      <label class="kecil" style="margin-left:10px"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar saat ini</label></div>
    @endif
    <input class="in" type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp">

    <label class="fl" style="margin-top:14px">
      <input type="hidden" name="aktif" value="0">
      <input type="checkbox" name="aktif" value="1" @checked($aktif)> Tampilkan di toko
    </label>
  </div>

  <div class="panel">
    <div class="kepala" style="margin-bottom:8px"><b>Varian (ukuran dan warna)</b><button type="button" class="btn" id="buka-modal">+ Tambah Varian</button></div>
    <div class="tbl"><table>
      <thead><tr><th>Ukuran</th><th>Warna</th><th>Stok</th><th></th></tr></thead>
      <tbody id="tb"></tbody>
    </table></div>
    <div class="bad" id="galat-varian" style="display:none;margin:10px 0 0">Tambahkan minimal satu varian.</div>
    <input type="hidden" name="varian_json" id="varian_json">
  </div>

  <button type="submit" class="btn">{{ $edit ? 'Simpan Perubahan' : 'Simpan Produk' }}</button>
</form>
@if($edit)
@include('admin._galeri')
@else
<p class="kecil" style="margin-top:14px">Simpan produk dan variannya dulu. Setelah itu buka Ubah untuk menambahkan foto per warna.</p>
@endif

<div class="overlay" id="modal" hidden>
  <div class="kotak">
    <h3 style="margin:0 0 6px">Tambah varian</h3>
    <label class="fl">Ukuran (boleh pilih lebih dari satu)</label>
    <div id="ukuran-chips">
      <button type="button" class="chip" data-u="XS">XS</button><button type="button" class="chip" data-u="S">S</button><button type="button" class="chip" data-u="M">M</button><button type="button" class="chip" data-u="L">L</button><button type="button" class="chip" data-u="XL">XL</button><button type="button" class="chip" data-u="XXL">XXL</button><button type="button" class="chip" data-u="All Size">All Size</button>
    </div>
    <input class="in" id="u-lain" maxlength="10" placeholder="Ukuran lain, misalnya 38">

    <label class="fl">Warna</label>
    <div class="inline">
      <div style="flex:2"><input class="in" id="w-nama" maxlength="30" placeholder="Nama warna, misalnya Navy"></div>
      <div style="flex:0 0 64px;min-width:64px"><input type="color" id="w-kode" value="#111111" style="width:100%;height:40px;border:1px solid var(--line);border-radius:8px;padding:2px;background:#fff"></div>
    </div>
    <div style="margin-top:8px" id="preset"></div>

    <label class="fl" for="w-stok">Stok per kombinasi</label>
    <input class="in" type="number" min="0" max="100000" id="w-stok" value="10">

    <div class="bad" id="galat-modal" style="display:none;margin-top:12px"></div>
    <div style="display:flex;gap:8px;margin-top:16px;justify-content:flex-end">
      <button type="button" class="btn abu" id="tutup-modal">Batal</button>
      <button type="button" class="btn" id="tambah-varian">Tambahkan</button>
    </div>
  </div>
</div>
@endsection

@push('skrip')
<script>
(function () {
  const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  let rows = @json($awal).map(r => ({ukuran: r.ukuran, warna: r.warna, kode_warna: r.kode_warna || '#000000', stok: Number(r.stok) || 0}));
  const tb = document.getElementById('tb');
  const modal = document.getElementById('modal');
  const terpilih = new Set();
  const presets = [['Hitam','#111111'],['Putih','#f5f5f5'],['Navy','#1f2a44'],['Merah','#c0392b'],['Hijau','#2e7d32'],['Krem','#e9dfd3'],['Cokelat','#8a5a44'],['Abu','#9e9e9e']];

  function gambar() {
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="4" class="kosong">Belum ada varian.</td></tr>'; return; }
    tb.innerHTML = rows.map((r, i) =>
      '<tr><td>' + esc(r.ukuran) + '</td>' +
      '<td><i class="sw" style="background:' + esc(r.kode_warna) + '"></i> ' + esc(r.warna) + '</td>' +
      '<td><input class="in st" type="number" min="0" style="width:100px" value="' + r.stok + '" data-i="' + i + '"></td>' +
      '<td><button type="button" class="link bad" data-h="' + i + '">Hapus</button></td></tr>').join('');
  }

  tb.addEventListener('input', e => {
    if (e.target.classList.contains('st')) { rows[Number(e.target.dataset.i)].stok = Math.max(0, Number(e.target.value) || 0); }
  });
  tb.addEventListener('click', e => {
    const h = e.target.closest('[data-h]');
    if (h) { rows.splice(Number(h.dataset.h), 1); gambar(); }
  });

  document.getElementById('preset').innerHTML = presets.map(p =>
    '<button type="button" class="pre" data-n="' + p[0] + '" data-k="' + p[1] + '"><i class="sw" style="background:' + p[1] + '"></i>' + p[0] + '</button>').join('');
  document.getElementById('preset').addEventListener('click', e => {
    const b = e.target.closest('.pre'); if (!b) return;
    document.getElementById('w-nama').value = b.dataset.n;
    document.getElementById('w-kode').value = b.dataset.k;
  });

  document.getElementById('ukuran-chips').addEventListener('click', e => {
    const c = e.target.closest('.chip'); if (!c) return;
    const u = c.dataset.u;
    if (terpilih.has(u)) { terpilih.delete(u); c.classList.remove('on'); } else { terpilih.add(u); c.classList.add('on'); }
  });

  function bukaModal() {
    terpilih.clear();
    document.querySelectorAll('#ukuran-chips .chip').forEach(c => c.classList.remove('on'));
    document.getElementById('u-lain').value = '';
    document.getElementById('w-nama').value = '';
    document.getElementById('w-kode').value = '#111111';
    document.getElementById('galat-modal').style.display = 'none';
    modal.hidden = false;
  }
  const tutup = () => { modal.hidden = true; };
  document.getElementById('buka-modal').onclick = bukaModal;
  document.getElementById('tutup-modal').onclick = tutup;
  modal.addEventListener('click', e => { if (e.target === modal) tutup(); });

  document.getElementById('tambah-varian').onclick = () => {
    const galat = document.getElementById('galat-modal');
    const ukuran = new Set(terpilih);
    const lain = document.getElementById('u-lain').value.trim();
    if (lain) { ukuran.add(lain); }
    const warna = document.getElementById('w-nama').value.trim();
    const kode = document.getElementById('w-kode').value;
    const stok = Math.max(0, Number(document.getElementById('w-stok').value) || 0);
    if (!ukuran.size) { galat.textContent = 'Pilih minimal satu ukuran.'; galat.style.display = 'block'; return; }
    if (!warna) { galat.textContent = 'Isi nama warna.'; galat.style.display = 'block'; return; }
    ukuran.forEach(u => {
      const ada = rows.find(r => r.ukuran.toLowerCase() === u.toLowerCase() && r.warna.toLowerCase() === warna.toLowerCase());
      if (ada) { ada.stok = stok; ada.kode_warna = kode; } else { rows.push({ukuran: u, warna: warna, kode_warna: kode, stok: stok}); }
    });
    gambar(); tutup();
  };

  document.getElementById('form-produk').addEventListener('submit', e => {
    if (!rows.length) { e.preventDefault(); document.getElementById('galat-varian').style.display = 'block'; return; }
    document.getElementById('varian_json').value = JSON.stringify(rows);
  });

  gambar();
})();
</script>
@endpush
