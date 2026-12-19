<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminOperasionalTest extends TestCase
{
    private const P = '66666666-6666-4666-8666-666666666666';
    private const G = '77777777-7777-4777-8777-777777777777';

    protected function setUp(): void
    {
        parent::setUp();
        config(['auctora.layanan.stok' => 'http://stok.test/api/v1', 'auctora.layanan.pesanan' => 'http://pesanan.test/api/v1']);
    }

    private function sesiPemilik(): array
    {
        return ['pengguna' => ['username' => 'pemilik', 'role' => 'pemilik'], 'token' => 'tok', 'token_exp' => time() + 3600];
    }

    private function pesanan(string $status, int $total): array
    {
        return [
            'id' => '55555555-5555-4555-8555-555555555555', 'kode' => 'AUC-1', 'status' => $status, 'status_label' => $status,
            'nama' => 'Sinta', 'wa' => '6281234567890', 'kota' => 'Bandung', 'kurir' => 'JNE', 'berat_gram' => 400,
            'subtotal' => $total, 'ongkir' => 0, 'total' => $total, 'metode_bayar' => 'transfer_bank',
            'dibuat' => now()->toIso8601String(),
            'items' => [['nama' => 'Kaos Polos', 'ukuran' => 'M', 'warna' => 'Putih', 'harga' => $total, 'qty' => 2]],
            'timeline' => [],
        ];
    }

    public function test_dasbor_menghitung_omzet_terlaris_dan_stok_menipis(): void
    {
        Http::fake([
            '*/toko/admin/pesanan' => Http::response(['data' => [$this->pesanan('dibayar', 100000), $this->pesanan('menunggu_pembayaran', 50000)]]),
            '*/admin/produk' => Http::response(['data' => [[
                'id' => self::P, 'nama' => 'Blouse Satin', 'varian' => [
                    ['id' => 'v1', 'ukuran' => 'S', 'warna' => 'Navy', 'kode_warna' => '#1f2a44', 'stok' => 2],
                    ['id' => 'v2', 'ukuran' => 'M', 'warna' => 'Navy', 'kode_warna' => '#1f2a44', 'stok' => 40],
                ],
            ]]]),
        ]);

        $this->withSession($this->sesiPemilik())->get('/admin/dasbor')
            ->assertOk()->assertSee('Dasbor')->assertSee('100.000')->assertSee('Kaos Polos')
            ->assertSee('Blouse Satin')->assertSee('Sisa 2');
    }

    public function test_dasbor_wajib_login_pemilik(): void
    {
        $this->get('/admin/dasbor')->assertRedirect();
    }

    public function test_urutan_foto_diteruskan_ke_stok(): void
    {
        Http::fake(['*/pindah' => Http::response(['data' => ['galeri' => []]])]);

        $this->withSession($this->sesiPemilik())
            ->post('/admin/produk/'.self::P.'/galeri/'.self::G.'/pindah', ['arah' => 'awal'])
            ->assertRedirect(route('admin.produk.ubah', self::P))->assertSessionHas('ok');

        Http::assertSent(fn ($r) => str_contains($r->url(), '/pindah') && $r['arah'] === 'awal');
    }
}
