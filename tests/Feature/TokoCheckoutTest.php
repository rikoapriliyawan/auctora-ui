<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TokoCheckoutTest extends TestCase
{
    private const P = '22222222-2222-4222-8222-222222222222';
    private const V = '33333333-3333-4333-8333-333333333333';
    private const KODE = 'AUC-261218-ABCDE';

    private function sesi(): array
    {
        return ['keranjang' => [self::V => [
            'kunci' => self::V, 'produk_id' => self::P, 'varian_id' => self::V, 'nama' => 'Kemeja Linen',
            'ukuran' => 'M', 'warna' => 'Putih', 'harga' => 149000, 'berat_gram' => 400, 'stok' => 3, 'qty' => 2,
        ]]];
    }

    private function form(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Sinta', 'wa' => '081234567890', 'alamat' => 'Jl. Merdeka No. 1', 'kota' => 'Bandung',
            'kurir' => 'JNE Reguler', 'metode_bayar' => 'transfer_bank',
        ], $ubah);
    }

    private function pesanan(): array
    {
        return [
            'id' => 'x', 'kode' => self::KODE, 'status' => 'dikirim', 'status_label' => 'Pesanan dikirim',
            'nama' => 'Sinta', 'wa' => '6281234567890', 'kota' => 'Bandung', 'kurir' => 'JNE Reguler',
            'subtotal' => 298000, 'ongkir' => 9000, 'total' => 307000,
            'items' => [['nama' => 'Kemeja Linen', 'ukuran' => 'M', 'warna' => 'Putih', 'harga' => 149000, 'qty' => 2]],
            'timeline' => [
                ['status' => 'menunggu_pembayaran', 'label' => 'Menunggu pembayaran', 'catatan' => null, 'waktu' => '2026-12-18T03:00:00+00:00'],
                ['status' => 'dikirim', 'label' => 'Pesanan dikirim', 'catatan' => 'Resi 123', 'waktu' => '2026-12-18T05:00:00+00:00'],
            ],
        ];
    }

    public function test_checkout_dengan_keranjang_kosong_kembali_ke_keranjang(): void
    {
        $this->get('/checkout')->assertRedirect('/keranjang');
    }

    public function test_form_checkout_tanpa_tombol_wa_mengambang(): void
    {
        Http::fake(['*/toko/kota' => Http::response(['data' => ['Bandung', 'Jakarta']])]);

        $this->withSession($this->sesi())->get('/checkout')
            ->assertOk()->assertSee('Bandung')->assertSee('Buat Pesanan')->assertDontSee('wa.me', false);
    }

    public function test_ongkir_memakai_berat_keranjang(): void
    {
        Http::fake(['*/toko/ongkir*' => Http::response(['data' => [['kurir' => 'JNE Reguler', 'biaya_per_kg' => 9000, 'kg' => 1, 'ongkir' => 9000]]])]);

        $this->withSession($this->sesi())->getJson('/checkout/ongkir?kota=Bandung')
            ->assertOk()->assertJsonPath('data.0.ongkir', 9000);

        Http::assertSent(fn ($r) => str_contains($r->url(), 'berat_gram=800'));
    }

    public function test_simpan_sukses_mengosongkan_keranjang(): void
    {
        Http::fake(['*/toko/checkout' => Http::response(['data' => ['kode' => self::KODE, 'wa' => '6281234567890', 'total' => 307000]], 201)]);

        $this->withSession($this->sesi())->post('/checkout', $this->form())
            ->assertRedirect('/checkout/selesai/'.self::KODE)
            ->assertSessionMissing('keranjang');

        Http::assertSent(fn ($r) => str_contains($r->url(), '/toko/checkout')
            && $r['items'][0]['varian_id'] === self::V && $r['items'][0]['qty'] === 2);
    }

    public function test_simpan_gagal_stok_menampilkan_pesan(): void
    {
        Http::fake(['*/toko/checkout' => Http::response(['detail' => 'Stok Kemeja Linen tersisa 1.'], 409)]);

        $this->withSession($this->sesi())->post('/checkout', $this->form())
            ->assertSessionHas('galat')->assertSessionHas('keranjang');
    }

    public function test_halaman_selesai_menampilkan_rekening_dan_tombol_wa(): void
    {
        Http::fake([
            '*/toko/pesanan/*' => Http::response(['data' => $this->pesanan()]),
            '*/toko/rekening' => Http::response(['data' => [['id' => 'r', 'bank' => 'BCA', 'nomor' => '1234567890', 'atas_nama' => 'Auctora Collection']]]),
        ]);

        $this->withSession(['pesanan_terakhir' => ['kode' => self::KODE, 'wa' => '6281234567890']])
            ->get('/checkout/selesai/'.self::KODE)
            ->assertOk()->assertSee('BCA')->assertSee(self::KODE)->assertSee('wa.me', false);
    }

    public function test_selesai_tanpa_sesi_diarahkan_ke_lacak(): void
    {
        $this->get('/checkout/selesai/'.self::KODE)->assertRedirect('/lacak');
    }

    public function test_lacak_menampilkan_timeline(): void
    {
        Http::fake(['*/toko/lacak*' => Http::response(['data' => [$this->pesanan()]])]);

        $this->get('/lacak?wa=081234567890')
            ->assertOk()->assertSee(self::KODE)->assertSee('Pesanan dikirim')->assertSee('Menunggu pembayaran');
    }
}
