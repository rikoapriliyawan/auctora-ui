<?php
namespace Tests\Feature;
use Tests\TestCase;
class TransferAccessTest extends TestCase {
 public function test_transfer_requires_checkout_session():void {$this->get('/toko/pembayaran')->assertNotFound();}
 public function test_bank_admin_requires_login():void {$this->get('/admin/rekening-bank')->assertRedirect('/login');}
}
