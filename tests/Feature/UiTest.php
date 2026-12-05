<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UiTest extends TestCase
{
    private const KAOS = 'e5f7a9b1-4d6e-4f80-b1a2-2d3e4f5a6b7c';
    private const P1 = '7c9e6679-7425-40de-944b-e07fc1f90ae7';
    private const B1 = '9b2d4f6a-1c3e-4a5b-8c7d-0e1f2a3b4c5d';

    protected function setUp(): void
    {
        parent::setUp();
        config(['auctora.layanan' => [
            'auth' => 'http://auth.test/api/v1',
            'pesanan' => 'http://pesanan.test/api/v1',
            'stok' => 'http://stok.test/api/v1',
            'pembayaran' => 'http://bayar.test/api/v1',
        ]]);
    }

    private function masukSebagai(string $role): static
    {
        return $this->withSession([
            'token' => 'token-palsu',
            'pengguna' => ['id' => 1, 'username' => $role, 'nama' => ucfirst($role), 'role' => $role],
            'token_exp' => time() + 3600,
        ]);
    }

    public function test_halaman_pos_butuh_login(): void
    {
        $this->get('/pesanan/baru')->assertRedirect('/login');
    }

    public function test_login_berhasil_menyimpan_sesi(): void
    {
        Http::fake(['auth.test/*' => Http::response([
            'access_token' => 'abc', 'token_type' => 'Bearer', 'expires_in' => 3600,
            'pengguna' => ['id' => 1, 'username' => 'kasir', 'nama' => 'Kasir', 'role' => 'operator'],
        ])]);

        $this->post('/login', ['username' => 'kasir', 'password' => 'x'])
            ->assertRedirect('/')
            ->assertSessionHas('token', 'abc')
            ->assertSessionHas('pengguna.role', 'operator');
    }

    public function test_login_gagal_menampilkan_pesan_dari_api(): void
    {
        Http::fake(['auth.test/*' => Http::response(
            ['status' => 401, 'title' => 'Kredensial salah', 'detail' => 'Username atau password salah.'], 401)]);

        $this->post('/login', ['username' => 'kasir', 'password' => 'salah'])
            ->assertRedirect()
            ->assertSessionHas('galat', 'Username atau password salah.')
            ->assertSessionMissing('token');
    }

    public function test_logout_menghapus_sesi(): void
    {
        $this->masukSebagai('operator')->post('/logout')
            ->assertRedirect('/login')
            ->assertSessionMissing('token');
    }

    public function test_operator_melihat_form_pesanan_dengan_daftar_barang(): void
    {
        Http::fake(['stok.test/*' => Http::response(['data' => [
            ['id' => self::KAOS, 'nama' => 'Kaos Polos', 'harga' => 55000, 'stok' => 3],
        ]])]);

        $this->masukSebagai('operator')->get('/pesanan/baru')
            ->assertOk()->assertSee('Kaos Polos')->assertDontSee('Buku Transaksi');
    }

    public function test_stok_kurang_menampilkan_pesan_dari_api(): void
    {
        Http::fake(['pesanan.test/*' => Http::response([
            'status' => 409, 'title' => 'Stok tidak cukup',
            'detail' => 'Stok Kaos Polos tidak cukup: tersedia 3, diminta 5.',
        ], 409)]);

        $this->masukSebagai('operator')->post('/pesanan', ['jumlah' => [self::KAOS => 5]])
            ->assertSessionHas('galat', 'Stok Kaos Polos tidak cukup: tersedia 3, diminta 5.');
    }

    public function test_token_kedaluwarsa_mengalihkan_ke_login(): void
    {
        Http::fake(['stok.test/*' => Http::response([
            'status' => 401, 'title' => 'Token kedaluwarsa',
            'detail' => 'Token sudah kedaluwarsa, silakan masuk kembali.',
        ], 401)]);

        $this->masukSebagai('operator')->get('/pesanan/baru')
            ->assertRedirect('/login')
            ->assertSessionHas('galat', 'Token sudah kedaluwarsa, silakan masuk kembali.')
            ->assertSessionMissing('token');
    }

    public function test_operator_tidak_boleh_membuka_buku_transaksi_dan_stok(): void
    {
        $this->masukSebagai('operator')->get('/transaksi')->assertStatus(403);
        $this->masukSebagai('operator')->get('/stok')->assertStatus(403);
    }

    public function test_pemilik_melihat_buku_transaksi_dengan_status_pembayaran(): void
    {
        Http::fake([
            'pesanan.test/*' => Http::response(['data' => [[
                'id' => self::P1, 'nama_pelanggan' => 'rina_live', 'total' => 185000,
                'dibuat_oleh' => 'kasir1', 'dibuat_pada' => '2026-12-05T03:00:00Z', 'item' => [],
            ]]]),
            'bayar.test/*' => Http::response(['data' => [[
                'id' => self::B1, 'pesanan_id' => self::P1, 'nominal' => 185000,
                'metode' => 'transfer_bank', 'status' => 'menunggu_konfirmasi',
            ]]]),
        ]);

        $this->masukSebagai('pemilik')->get('/transaksi')
            ->assertOk()
            ->assertSee('rina_live')
            ->assertSee('185.000')
            ->assertSee('Menunggu konfirmasi');
    }

    public function test_pemilik_mengubah_stok(): void
    {
        Http::fake(['stok.test/*' => Http::response(
            ['id' => self::KAOS, 'nama' => 'Kaos Polos', 'harga' => 55000, 'stok' => 9])]);

        $this->masukSebagai('pemilik')->post('/stok/'.self::KAOS, ['stok' => 9])
            ->assertSessionHas('sukses');

        Http::assertSent(fn ($r) => $r->method() === 'PATCH'
            && str_ends_with($r->url(), '/barang/'.self::KAOS.'/stok'));
    }
}
