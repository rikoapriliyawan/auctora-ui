<?php

return [
    'pesanan_url' => env('TOKO_PESANAN_URL', 'http://host.docker.internal:8002/api/v1'),
    'pembayaran_url' => env('TOKO_PEMBAYARAN_URL', 'http://host.docker.internal:80/api/v1'),
    'wa' => env('WA_NOMOR', '6281234567890'),
];
