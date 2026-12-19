<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TokoGaleriTest extends TestCase
{
    private const P = '66666666-6666-4666-8666-666666666666';
    private const G = '77777777-7777-4777-8777-777777777777';

    protected function setUp(): void
    {
        parent::setUp();
        config(['auctora.layanan.stok' => 'http://stok.test/api/v1']);
    }

    private function sesiPemilik(): array
    {
        return ['pengguna' => ['username' => 'pemilik', 'role' => 'pemilik'], 'token' => 'tok', 'token_exp' => time() + 3600];
    }

    private function produk(): array
    {
        return [
            'id' => self::P, 'nama' => 'Kaos Polos', 'deskripsi' => null, 'kategori_id' => null,
            'kategori' => ['id' => 'k1', 'nama' => 'Atasan', 'slug' => 'atasan'],
            'harga' => 65000, 'harga_diskon' => null, 'harga_efektif' => 65000, 'berat_gram' => 225, 'aktif' => true,
            'gambar' => 'http://stok.test/api/v1/katalog/gambar/g1.jpg',
            'galeri' => [
                ['id' => self::G, 'url' => 'http://stok.test/api/v1/katalog/gambar/g1.jpg', 'warna' => 'Putih'],
                ['id' => 'g2', 'url' => 'http://stok.test/api/v1/katalog/gambar/g2.jpg', 'warna' => 'Hitam'],
            ],
            'varian' => [
                ['id' => 'v1', 'ukuran' => 'M', 'warna' => 'Putih', 'kode_warna' => '#f5f5f5', 'stok' => 5],
                ['id' => 'v2', 'ukuran' => 'M', 'warna' => 'Hitam', 'kode_warna' => '#111111', 'stok' => 0],
            ],
        ];
    }

    public function test_katalog_memuat_foto_per_warna(): void
    {
        Http::fake([
            '*/katalog/kategori' => Http::response(['data' => [['id' => 'k1', 'nama' => 'Atasan', 'slug' => 'atasan']]]),
            '*/katalog/produk*' => Http::response(['data' => [$this->produk()]]),
        ]);

        $this->get('/toko')->assertOk()->assertSee('Kaos Polos')->assertSee('g1.jpg', false)->assertSee('g2.jpg', false);
    }

    public function test_form_ubah_menampilkan_bagian_foto(): void
    {
        Http::fake([
            '*/admin/kategori' => Http::response(['data' => []]),
            '*/admin/produk/*' => Http::response(['data' => $this->produk()]),
        ]);

        $this->withSession($this->sesiPemilik())->get('/admin/produk/'.self::P.'/ubah')
            ->assertOk()->assertSee('Foto produk')->assertSee('g2.jpg', false);
    }

    public function test_unggah_foto_dikirim_multipart(): void
    {
        Http::fake(['*/galeri' => Http::response(['data' => ['galeri' => []]], 201)]);

        $this->withSession($this->sesiPemilik())
            ->post('/admin/produk/'.self::P.'/galeri', [
                'gambar' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
                'warna' => 'Putih',
            ])
            ->assertRedirect(route('admin.produk.ubah', self::P))->assertSessionHas('ok');

        Http::assertSent(fn ($r) => $r->isMultipart() && str_contains($r->url(), '/galeri'));
    }

    public function test_hapus_foto(): void
    {
        Http::fake(['*/galeri/*' => Http::response(['data' => ['galeri' => []]])]);

        $this->withSession($this->sesiPemilik())
            ->delete('/admin/produk/'.self::P.'/galeri/'.self::G)
            ->assertRedirect(route('admin.produk.ubah', self::P))->assertSessionHas('ok');

        Http::assertSent(fn ($r) => $r->method() === 'DELETE' && str_contains($r->url(), '/galeri/'.self::G));
    }
}
