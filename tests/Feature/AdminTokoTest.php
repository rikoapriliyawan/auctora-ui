<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminTokoTest extends TestCase
{
    private const ID = '55555555-5555-4555-8555-555555555555';

    protected function setUp(): void
    {
        parent::setUp();
        config(['auctora.layanan.stok' => 'http://stok.test/api/v1',
            'auctora.layanan.pesanan' => 'http://pesanan.test/api/v1',
            'auctora.layanan.pembayaran' => 'http://bayar.test/api/v1']);
    }

    private function sesiPemilik(): array
    {
        return ['pengguna' => ['username' => 'pemilik', 'role' => 'pemilik'], 'token' => 'tok', 'token_exp' => time() + 3600];
    }

    private function formProduk(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Dress Midi', 'harga' => 250000, 'berat_gram' => 450, 'aktif' => '1',
            'varian_json' => json_encode([['ukuran' => 'S', 'warna' => 'Merah', 'kode_warna' => '#ff0000', 'stok' => 5]]),
        ], $ubah);
    }

    public function test_tamu_tidak_bisa_membuka_admin(): void
    {
        $this->get('/admin/produk')->assertRedirect();
    }

    public function test_daftar_produk_tampil(): void
    {
        Http::fake(['*/admin/produk' => Http::response(['data' => [[
            'id' => self::ID, 'nama' => 'Dress Midi', 'kategori' => ['nama' => 'Dress'], 'harga' => 250000, 'harga_diskon' => 199000,
            'berat_gram' => 450, 'aktif' => true, 'gambar' => null, 'total_stok' => 8, 'varian' => [['id' => 'v']],
        ]]])]);

        $this->withSession($this->sesiPemilik())->get('/admin/produk')
            ->assertOk()->assertSee('Dress Midi')->assertSee('199.000');
    }

    public function test_simpan_produk_meneruskan_data_dengan_token(): void
    {
        Http::fake(['*/admin/produk' => Http::response(['data' => ['id' => self::ID]], 201)]);

        $this->withSession($this->sesiPemilik())->post('/admin/produk', $this->formProduk())
            ->assertRedirect(route('admin.produk'));

        Http::assertSent(fn ($r) => str_contains($r->url(), '/admin/produk')
            && $r->hasHeader('Authorization', 'Bearer tok')
            && $r['nama'] === 'Dress Midi' && str_contains($r['varian_json'], 'Merah'));
    }

    public function test_diskon_tidak_valid_tidak_dikirim(): void
    {
        Http::fake();

        $this->withSession($this->sesiPemilik())->post('/admin/produk', $this->formProduk(['harga_diskon' => 300000]))
            ->assertSessionHasErrors('harga_diskon');

        Http::assertNothingSent();
    }

    public function test_upload_gambar_dikirim_sebagai_multipart(): void
    {
        Http::fake(['*/admin/kategori' => Http::response(['data' => ['id' => self::ID]], 201)]);

        $this->withSession($this->sesiPemilik())
            ->post('/admin/kategori', ['nama' => 'Dress', 'gambar' => UploadedFile::fake()->image('d.jpg')])
            ->assertRedirect(route('admin.kategori'));

        Http::assertSent(fn ($r) => $r->isMultipart() && str_contains($r->url(), '/admin/kategori'));
    }

    public function test_ubah_status_pesanan(): void
    {
        Http::fake(['*/toko/admin/pesanan/*/status' => Http::response(['data' => ['status' => 'dibayar']])]);

        $this->withSession($this->sesiPemilik())
            ->post('/admin/pesanan/'.self::ID.'/status', ['status' => 'dibayar', 'catatan' => 'Transfer masuk'])
            ->assertSessionHas('ok');

        Http::assertSent(fn ($r) => $r->method() === 'PATCH' && $r['status'] === 'dibayar');
    }

    public function test_perbarui_rekening_memakai_patch(): void
    {
        Http::fake(['*/toko/admin/rekening/*' => Http::response(['data' => ['id' => self::ID]])]);

        $this->withSession($this->sesiPemilik())
            ->post('/admin/rekening/'.self::ID, ['bank' => 'BCA', 'nomor' => '1234567890', 'atas_nama' => 'Auctora'])
            ->assertRedirect(route('admin.rekening'));

        Http::assertSent(fn ($r) => $r->method() === 'PATCH' && $r['aktif'] === false);
    }

    public function test_simpan_tarif(): void
    {
        Http::fake(['*/toko/admin/tarif' => Http::response(['data' => ['id' => self::ID]], 201)]);

        $this->withSession($this->sesiPemilik())
            ->post('/admin/tarif', ['kota' => 'Semarang', 'kurir' => 'JNE Reguler', 'biaya_per_kg' => 11000])
            ->assertRedirect(route('admin.tarif'))->assertSessionHas('ok');
    }
}
