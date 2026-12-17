<?php
namespace Tests\Feature;
use Tests\TestCase;
class CheckoutAccessTest extends TestCase {public function test_admin_ongkir_requires_login():void{$this->get('/admin/ongkos-kirim')->assertRedirect('/login');}}
