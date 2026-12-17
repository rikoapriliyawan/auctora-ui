<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Support\Facades\Http;
class AdminDashboardTest extends TestCase
{
    public function test_dashboard_requires_login():void {$this->get('/admin/dashboard')->assertRedirect('/login');}
    public function test_operator_cannot_access_dashboard():void {$this->withSession(['token'=>'test','pengguna'=>['role'=>'operator']])->get('/admin/dashboard')->assertForbidden();}
    public function test_owner_dashboard_uses_confirmed_payments():void {
        config(['auctora.layanan'=>['pesanan'=>'http://pesanan.test/api/v1','pembayaran'=>'http://bayar.test/api/v1','stok'=>'http://stok.test/api/v1']]);
        Http::fake(['pesanan.test/*'=>Http::response(['data'=>[]]),'bayar.test/*'=>Http::response(['data'=>[['pesanan_id'=>'a','nominal'=>125000,'status'=>'dikonfirmasi'],['pesanan_id'=>'b','nominal'=>99000,'status'=>'menunggu_konfirmasi']]]),'stok.test/*'=>Http::response(['data'=>['produk'=>[],'barang'=>[]]])]);
        $this->withSession(['token'=>'test','pengguna'=>['role'=>'pemilik','nama'=>'Pemilik']])->get('/admin/dashboard')->assertOk()->assertSee('Rp 125.000')->assertDontSee('Rp 224.000');
    }
    public function test_rich_text_removes_unsafe_markup():void {
        $safe=\App\Support\KontenHtml::aman('<p onclick="bad()"><strong>Halo</strong><script>alert(1)</script><a href="javascript:bad()">link</a></p>');
        $this->assertSame('<p><strong>Halo</strong>link</p>',$safe);
    }
}
