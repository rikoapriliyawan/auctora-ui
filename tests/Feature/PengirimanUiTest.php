<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class PengirimanUiTest extends TestCase
{
    public function test_pengiriman_hanya_pemilik(): void
    {
        $this->get('/admin/pengiriman')->assertRedirect('/login');
        $this->withSession(['token'=>'test','pengguna'=>['role'=>'operator']])->get('/admin/pengiriman')->assertForbidden();
    }

    public function test_pelacakan_publik_dan_tampilan_status(): void
    {
        $id=(string)Str::uuid();
        config(['checkout.key'=>str_repeat('k',64),'auctora.layanan.pesanan'=>'http://pesanan.test/api/v1','auctora.layanan.stok'=>'http://stok.test/api/v1']);
        Http::fake([
            'stok.test/*'=>Http::response(['data'=>[]]),
            'pesanan.test/api/v1/internal/lacak-pesanan'=>Http::response(['pesanan'=>['id'=>$id,'status'=>'dikirim','kurir'=>'JNT','nomor_resi'=>'JNT123'],'riwayat'=>[]]),
        ]);
        $this->get('/toko/lacak')->assertOk()->assertSee('Lacak pesanan');
        $this->post('/toko/lacak',['id'=>$id,'nomor_wa'=>'081234567890'])->assertOk()->assertSee('JNT123');
        Http::assertSent(fn($r)=>$r->url()==='http://pesanan.test/api/v1/internal/lacak-pesanan' && $r->hasHeader('X-Checkout-Key',str_repeat('k',64)));
    }
}
