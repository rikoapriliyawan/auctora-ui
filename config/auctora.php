<?php

return [
    'layanan' => [
        'auth' => env('AUTH_URL', 'http://host.docker.internal:8001/api/v1'),
        'pesanan' => env('PESANAN_URL', 'http://host.docker.internal:8002/api/v1'),
        'stok' => env('STOK_URL', 'http://host.docker.internal:8003/api/v1'),
        'pembayaran' => env('PEMBAYARAN_URL', 'http://host.docker.internal/api/v1'),
    ],
];
