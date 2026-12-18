<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TokoTest extends TestCase
{
    private const P = '22222222-2222-4222-8222-222222222222';
    private const V = '33333333-3333-4333-8333-333333333333';

    protected function setUp(): void
    {
        parent::setUp();
        config(['auctora.layanan.stok' => 'http://stok.test/api/v1']);
    }

    private function produk(): array
    {
        return [
            'id' => self::P, 'nama' => 'Kemeja Linen', 'deskripsi' => null,
            'kategori' => ['id' => 'k1', 'nama' => 'Atasan', 'slug' => 'atasan'],
            'harga' => 189000, 'harga_diskon' => 149000, 'harga_efektif' => 149000,
            'berat_gram' => 400, 'gambar' => null,
            'varian' => [['id' => self::V, 'ukuran' => 'M', 'warna' => 'Putih', 'kode_warna' => '#f5f5f5', 'stok' => 3]],
        ];
    }

    private function fakeKatalog(): void
    {
        Http::fake([
            '*/katalog/kategori' => Http::response(['data' => [['id' => 'k1', 'nama' => 'Atasan', 'slug' => 'atasan']]]),
            '*/katalog/produk/*' => Http::response(['data' => $this->produk()]),
            '*/katalog/produk*' => Http::response(['data' => [$this->produk()]]),
        ]);
    }

    public function test_halaman_katalog_tampil_tanpa_login(): void
    {
        $this->fakeKatalog();

        $this->get('/toko')->assertOk()->assertSee('Kemeja Linen')->assertSee('Atasan')->assertSee('wa.me', false);
    }

    public function test_katalog_menangani_layanan_mati(): void
    {
        Http::fake(fn () => throw new ConnectionException('mati'));

        $this->get('/toko')->assertOk()->assertSee('tidak dapat dimuat');
    }

    public function test_tambah_ubah_hapus_keranjang(): void
    {
        $this->fakeKatalog();

        $this->postJson('/keranjang', ['produk_id' => self::P, 'varian_id' => self::V, 'qty' => 2])
            ->assertOk()->assertJsonPath('jumlah', 2)->assertJsonPath('total', 298000);

        $this->patchJson('/keranjang/'.self::V, ['qty' => 3])->assertOk()->assertJsonPath('jumlah', 3);
        $this->getJson('/keranjang/ringkas')->assertOk()->assertJsonPath('total', 447000);
        $this->deleteJson('/keranjang/'.self::V)->assertOk()->assertJsonPath('jumlah', 0);
    }

    public function test_stok_tidak_boleh_terlampaui(): void
    {
        $this->fakeKatalog();

        $this->postJson('/keranjang', ['produk_id' => self::P, 'varian_id' => self::V, 'qty' => 4])->assertStatus(422);
        $this->postJson('/keranjang', ['produk_id' => self::P, 'varian_id' => self::V, 'qty' => 3])->assertOk();
        $this->patchJson('/keranjang/'.self::V, ['qty' => 4])->assertStatus(422);
    }
}
