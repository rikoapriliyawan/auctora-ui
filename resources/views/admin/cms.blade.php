<div class="kartu"><h2>Identitas, promosi &amp; SEO</h2><p class="redup">Perubahan diterapkan pada storefront yang sudah ada.</p>
<form method="post" action="/admin/katalog/konten" enctype="multipart/form-data">@csrf
<label>Gambar hero/banner (JPG, PNG, WEBP maks 2 MB)<input type="file" name="file_gambar" accept="image/jpeg,image/png,image/webp"></label>
@if(!empty($data['konten']['banner_gambar']))<img src="{{ $data['konten']['banner_gambar'] }}" alt="Banner saat ini" style="max-width:300px;width:100%;display:block;margin:12px 0"><label><input type="checkbox" name="hapus_banner" value="1"> Hapus gambar banner</label>@endif
@foreach(['brand'=>'Brand','wa'=>'Nomor WhatsApp (628...)','hero'=>'Judul hero','promo'=>'Banner teks promo','flash_sale'=>'Akhir flash sale (ISO 8601, +07:00)','seo_title'=>'Judul SEO','seo_description'=>'Deskripsi SEO'] as $k=>$label)
<label>{{ $label }}<input name="{{ $k }}" value="{{ $data['konten'][$k]??'' }}" @if($k==='seo_title') maxlength="70" @elseif($k==='seo_description') maxlength="160" @endif></label>
@endforeach
<button>Simpan pengaturan</button></form></div>
<div class="kartu"><h2>Halaman informasi</h2><p class="redup">Editor mendukung teks tebal, miring, heading, daftar dan kutipan. Lampiran dan tautan tidak didukung.</p>
@if(is_file(public_path('vendor/trix/trix.umd.min.js')) && is_file(public_path('vendor/trix/trix.css')))
<link rel="stylesheet" href="{{ asset('vendor/trix/trix.css') }}"><script src="{{ asset('vendor/trix/trix.umd.min.js') }}" defer></script>
@else<p class="redup">Trix belum dipasang; gunakan editor teks biasa atau HTML sederhana.</p>@endif
<form method="post" action="/admin/katalog/konten" id="cms-form">@csrf
@foreach(['tentang'=>'Tentang Kami','cara_belanja'=>'Cara Belanja'] as $k=>$label)
@php($safe=\App\Support\KontenHtml::aman($data['konten'][$k.'_html']??null))
<label for="plain-{{ $k }}">{{ $label }}</label>
<textarea id="plain-{{ $k }}" name="{{ $k }}_html" maxlength="10000">{{ array_key_exists($k.'_html',$data['konten'])?$safe:nl2br(e($data['konten'][$k]??'')) }}</textarea>
<input type="hidden" id="rich-{{ $k }}" disabled><div hidden id="editor-{{ $k }}"><trix-editor input="rich-{{ $k }}"></trix-editor></div>
@endforeach
<button>Simpan halaman</button></form></div>
<script>
document.addEventListener('trix-file-accept', e=>e.preventDefault());
window.addEventListener('DOMContentLoaded',()=>{if(!customElements.get('trix-editor'))return;for(const k of ['tentang','cara_belanja']){const plain=document.getElementById('plain-'+k),rich=document.getElementById('rich-'+k),wrap=document.getElementById('editor-'+k),editor=wrap.querySelector('trix-editor');const init=()=>{editor.editor.loadHTML(plain.value);rich.name=plain.name;rich.disabled=false;plain.disabled=true;plain.hidden=true;wrap.hidden=false;};if(editor.editor)init();else editor.addEventListener('trix-initialize',init,{once:true});}});
</script>
