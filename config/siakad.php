<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SIAKAD API Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi koneksi ke API SIAKAD Poltekkes Bengkulu.
    | Credential diisi di .env, JANGAN hardcode di sini.
    |
    */

    'url'        => env('SIAKAD_URL', 'https://siakad.poltekkesbengkulu.ac.id/application/api/index.php'),
    'client_id'  => env('SIAKAD_CLIENT_ID'),
    'secret_key' => env('SIAKAD_SECRET_KEY'),
    'version'    => env('SIAKAD_VERSION', '1.0'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Options
    |--------------------------------------------------------------------------
    */
    'timeout'    => env('SIAKAD_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    |
    | Lama cache response (detik) untuk endpoint yang jarang berubah.
    | Set 0 untuk disable cache.
    |
    */
    'cache_ttl'  => env('SIAKAD_CACHE_TTL', 300),
];
