@php
  $warnaList = collect($produk['varian'] ?? [])->pluck('warna')->unique()->values()->all();
  $galeri = $produk['galeri'] ?? [];
@endphp
<div class="panel" style="margin-top:14px">
  <b>Foto produk</b>
  <p class="kecil">Foto pertama menjadi foto utama di katalog. Gunakan Utama, ◀, atau ▶ untuk mengatur urutan. Pilih warna saat mengunggah agar pembeli melihat foto yang sesuai.</p>
  <div style="display:flex;flex-wrap:wrap;gap:12px;margin:12px 0">
    @forelse($galeri as $g)
    <div style="width:120px;text-align:center">
      <img class="thumb" style="width:120px;height:120px" src="{{ $g['url'] }}" alt="">
      <div class="kecil">{{ $g['warna'] ?: 'Semua warna' }}@if($loop->first) · <b>Utama</b>@endif</div>
      <div style="display:flex;gap:6px;justify-content:center;flex-wrap:wrap">
        @if(! $loop->first)
        <form method="POST" action="{{ route('admin.galeri.pindah', [$produk['id'], $g['id']]) }}">@csrf<input type="hidden" name="arah" value="awal"><button type="submit" class="link">Utama</button></form>
        <form method="POST" action="{{ route('admin.galeri.pindah', [$produk['id'], $g['id']]) }}">@csrf<input type="hidden" name="arah" value="naik"><button type="submit" class="link">◀</button></form>
        @endif
        @if(! $loop->last)
        <form method="POST" action="{{ route('admin.galeri.pindah', [$produk['id'], $g['id']]) }}">@csrf<input type="hidden" name="arah" value="turun"><button type="submit" class="link">▶</button></form>
        @endif
      </div>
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
