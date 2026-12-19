@php
  $warnaList = collect($produk['varian'] ?? [])->pluck('warna')->unique()->values()->all();
  $galeri = $produk['galeri'] ?? [];
@endphp
<div class="panel" style="margin-top:14px">
  <b>Foto produk</b>
  <p class="kecil">Unggah beberapa foto sekaligus, lalu pilih warnanya agar pembeli melihat foto yang sesuai saat memilih warna itu. Foto pertama menjadi foto utama.</p>
  <div style="display:flex;flex-wrap:wrap;gap:12px;margin:12px 0">
    @forelse($galeri as $g)
    <div style="width:110px;text-align:center">
      <img class="thumb" style="width:110px;height:110px" src="{{ $g['url'] }}" alt="">
      <div class="kecil">{{ $g['warna'] ?: 'Semua warna' }}</div>
      <form method="POST" action="{{ route('admin.galeri.hapus', [$produk['id'], $g['id']]) }}" onsubmit="return confirm('Hapus foto ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="link bad">Hapus</button>
      </form>
    </div>
    @empty
    <span class="kecil">Belum ada foto.</span>
    @endforelse
  </div>
  <form method="POST" action="{{ route('admin.galeri.simpan', $produk['id']) }}" enctype="multipart/form-data" class="inline">
    @csrf
    <div><label class="fl" for="g-foto">Foto (boleh pilih banyak)</label><input class="in" type="file" id="g-foto" name="gambar[]" multiple required accept="image/jpeg,image/png,image/webp"></div>
    <div>
      <label class="fl" for="g-warna">Untuk warna</label>
      <select class="in" id="g-warna" name="warna">
        <option value="">Semua warna / umum</option>
        @foreach($warnaList as $w)
        <option value="{{ $w }}">{{ $w }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn">Unggah</button>
  </form>
</div>
