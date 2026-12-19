<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TokoDesainTest extends TestCase
{
    private const P = '88888888-8888-4888-8888-888888888888';

    protected function setUp(): void
    {
        parent::setUp();
        config(['auctora.layanan.stok' => 'http://stok.test/api/v1']);
    }

    private function produk(): array
    {
        return [
            'id' => self::P, 'nama' => 'Kaos Polos', 'deskripsi' => 'Kaos katun nyaman.',
            'kategori' => ['id' => 'k1', 'nama' => 'Atasan', 'slug' => 'atasan'],
            'harga' => 80000, 'harga_diskon' => 60000, 'harga_efektif' => 60000, 'berat_gram' => 225,
            'gambar' => 'http://stok.test/api/v1/katalog/gambar/g1.jpg',
            'galeri' => [
                ['id' => 'a', 'url' => 'http://stok.test/api/v1/katalog/gambar/g1.jpg', 'warna' => 'Putih'],
                ['id' => 'b', 'url' => 'http://stok.test/api/v1/katalog/gambar/g2.jpg', 'warna' => 'Hitam'],
            ],
            'varian' => [['id' => 'v1', 'ukuran' => 'M', 'warna' => 'Putih', 'kode_warna' => '#f5f5f5', 'stok' => 4]],
        ];
    }

    private function fakeKatalog(): void
    {
        Http::fake([
            '*/katalog/kategori' => Http::response(['data' => [['id' => 'k1', 'nama' => 'Atasan', 'slug' => 'atasan']]]),
            '*/katalog/produk*' => Http::response(['data' => [$this->produk()]]),
        ]);
    }

    public function test_detail_produk_tampil_dengan_meta_seo(): void
    {
        Http::fake(['*/katalog/produk/*' => Http::response(['data' => $this->produk()])]);

        $this->get('/produk/'.self::P)->assertOk()
            ->assertSee('Kaos Polos')->assertSee('og:title', false)->assertSee('Beli Sekarang');
    }

    public function test_detail_produk_tidak_ada_404(): void
    {
        Http::fake(['*/katalog/produk/*' => Http::response(['detail' => 'x'], 404)]);

        $this->get('/produk/'.self::P)->assertNotFound();
    }

    public function test_beranda_punya_hero_dan_kartu_dengan_badge_diskon(): void
    {
        $this->fakeKatalog();

        $this->get('/toko')->assertOk()->assertSee('Belanja Sekarang')->assertSee('Hemat 25%')->assertSee('/produk/'.self::P, false);
        $this->get('/toko?kategori=atasan')->assertOk()->assertDontSee('Belanja Sekarang');
    }

    public function test_login_menampilkan_pesan_galat(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk')->assertSee('Username');

        $this->withSession(['galat' => 'Username atau password salah.'])->get('/login')
            ->assertOk()->assertSee('Username atau password salah.');
    }
}
