<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TokoMidtransTest extends TestCase
{
    private const KODE = 'AUC-261218-ABCDE';
    private const WA = '6281234567890';

    protected function setUp(): void
    {
        parent::setUp();
        config(['toko.pesanan_url' => 'http://pesanan.test/api/v1', 'toko.pembayaran_url' => 'http://bayar.test/api/v1']);
    }

    private function sesi(): array
    {
        return ['pesanan_terakhir' => ['kode' => self::KODE, 'wa' => self::WA]];
    }

    private function pesanan(string $status = 'menunggu_pembayaran', string $label = 'Menunggu pembayaran'): array
    {
        return [
            'kode' => self::KODE, 'status' => $status, 'status_label' => $label, 'metode_bayar' => 'midtrans',
            'nama' => 'Sinta', 'wa' => self::WA, 'kota' => 'Bandung', 'kurir' => 'JNE Reguler',
            'subtotal' => 200000, 'ongkir' => 9000, 'total' => 209000,
            'items' => [['nama' => 'Kemeja Linen', 'ukuran' => 'M', 'warna' => 'Putih', 'harga' => 100000, 'qty' => 2]],
        ];
    }

    public function test_token_tanpa_sesi_pesanan_ditolak(): void
    {
        Http::fake();

        $this->postJson('/checkout/midtrans/token', ['kode' => self::KODE])->assertStatus(403);
        Http::assertNothingSent();
    }

    public function test_token_meneruskan_kode_dan_wa_dari_sesi(): void
    {
        Http::fake(['*/toko/midtrans/token' => Http::response(['data' => ['token' => 'tok-1', 'client_key' => 'ck', 'snap_js' => 'https://app.sandbox.midtrans.com/snap/snap.js']])]);

        $this->withSession($this->sesi())->postJson('/checkout/midtrans/token', ['kode' => self::KODE, 'wa' => '0800000000'])
            ->assertOk()->assertJsonPath('data.token', 'tok-1');

        Http::assertSent(fn ($r) => str_contains($r->url(), '/toko/midtrans/token') && $r['wa'] === self::WA && $r['kode'] === self::KODE);
    }

    public function test_sinkron_meneruskan_ke_pembayaran(): void
    {
        Http::fake(['*/toko/midtrans/sinkron' => Http::response(['data' => ['status' => 'dibayar']])]);

        $this->withSession($this->sesi())->postJson('/checkout/midtrans/sinkron', ['kode' => self::KODE])
            ->assertOk()->assertJsonPath('data.status', 'dibayar');
    }

    public function test_halaman_selesai_midtrans_menampilkan_tombol_bayar(): void
    {
        Http::fake([
            '*/toko/pesanan/*' => Http::response(['data' => $this->pesanan()]),
            '*/toko/rekening' => Http::response(['data' => []]),
        ]);

        $this->withSession($this->sesi())->get('/checkout/selesai/'.self::KODE)
            ->assertOk()->assertSee('Bayar Sekarang')->assertDontSee('Transfer ke rekening');
    }

    public function test_halaman_selesai_setelah_dibayar_tanpa_tombol(): void
    {
        Http::fake([
            '*/toko/pesanan/*' => Http::response(['data' => $this->pesanan('dibayar', 'Pembayaran diterima')]),
            '*/toko/rekening' => Http::response(['data' => []]),
        ]);

        $this->withSession($this->sesi())->get('/checkout/selesai/'.self::KODE)
            ->assertOk()->assertSee('Pembayaran diterima')->assertDontSee('Bayar Sekarang');
    }
}
