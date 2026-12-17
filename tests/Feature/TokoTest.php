<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TokoTest extends TestCase
{
    public function test_toko_publik(): void
    {
        Http::fake([
            '*' => Http::response(['data' => []]),
        ]);

        $this->get('/toko')
            ->assertOk()
            ->assertSee('Belum ada produk yang cocok.');
    }

    public function test_admin_memerlukan_login(): void
    {
        $this->get('/admin')
            ->assertRedirect('/login');
    }
}
