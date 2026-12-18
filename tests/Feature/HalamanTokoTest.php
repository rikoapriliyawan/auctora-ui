<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HalamanTokoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['auctora.layanan.stok' => 'http://stok.test/api/v1']);
    }

    private function sesiPemilik(): array
    {
        return ['pengguna' => ['username' => 'pemilik', 'role' => 'pemilik'], 'token' => 'tok', 'token_exp' => time() + 3600];
    }

    private function dataHalaman(): array
    {
        return ['data' => [
            'slug' => 'tentang-kami', 'judul' => 'Tentang Kami',
            'konten' => '<div>Kami berjualan <strong>pakaian</strong></div>',
            'banner' => 'http://stok.test/api/v1/katalog/gambar/b.jpg',
        ]];
    }

    public function test_halaman_publik_tampil_dengan_banner(): void
    {
        Http::fake(['*/katalog/halaman/*' => Http::response($this->dataHalaman())]);

        $this->get('/tentang-kami')->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('<strong>pakaian</strong>', false)
            ->assertSee('katalog/gambar/b.jpg', false);
    }

    public function test_halaman_tidak_ada_404(): void
    {
        Http::fake(['*/katalog/halaman/*' => Http::response(['detail' => 'x'], 404)]);

        $this->get('/cara-belanja')->assertNotFound();
    }

    public function test_layanan_gagal_menampilkan_pesan(): void
    {
        Http::fake(['*/katalog/halaman/*' => Http::response([], 500)]);

        $this->get('/cara-belanja')->assertOk()->assertSee('tidak dapat dimuat');
    }

    public function test_tamu_tidak_bisa_mengedit(): void
    {
        $this->get('/admin/halaman/tentang-kami')->assertRedirect();
    }

    public function test_form_edit_tampil_dengan_trix(): void
    {
        Http::fake(['*/admin/halaman/*' => Http::response($this->dataHalaman())]);

        $this->withSession($this->sesiPemilik())->get('/admin/halaman/tentang-kami')
            ->assertOk()->assertSee('trix-editor', false)->assertSee('Tentang Kami');
    }

    public function test_simpan_dengan_banner_dikirim_multipart(): void
    {
        Http::fake(['*/admin/halaman/*' => Http::response($this->dataHalaman())]);

        $this->withSession($this->sesiPemilik())
            ->post('/admin/halaman/cara-belanja', [
                'judul' => 'Cara Belanja', 'konten' => '<div>Langkah</div>', 'gambar' => UploadedFile::fake()->image('b.jpg'),
            ])
            ->assertRedirect(route('admin.halaman', 'cara-belanja'))->assertSessionHas('ok');

        Http::assertSent(fn ($r) => $r->isMultipart() && str_contains($r->url(), '/admin/halaman/cara-belanja'));
    }

    public function test_slug_tidak_dikenal_404(): void
    {
        $this->withSession($this->sesiPemilik())->get('/admin/halaman/lain')->assertNotFound();
    }
}
