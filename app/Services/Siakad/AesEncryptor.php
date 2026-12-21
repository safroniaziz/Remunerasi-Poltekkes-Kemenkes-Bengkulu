<?php

namespace App\Services\Siakad;

/**
 * Port dari client-api-siakad-2026/aes.funct.php
 *
 * Enkripsi 2-stage:
 * 1. Encrypt timestamp+secret → output_rand (sebagai "nonce")
 * 2. Encrypt payload pakai key hasil rehash(secret + output_rand)
 * 3. Return "output_rand:cipher"
 */
class AesEncryptor
{
    private const METHOD = 'AES-256-CBC';

    public function __construct(
        private readonly string $clientId,
        private readonly string $secretKey,
        private readonly string $version,
    ) {}

    public function encrypt(array $payload): string
    {
        $string    = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $secretIv  = $this->secretKey . $this->version . $this->clientId;
        $key       = substr(hash('sha256', $this->secretKey), 0, 32);
        $iv        = substr(hash('sha256', $secretIv), 0, 16);

        // Stage 1: encrypt timestamp jadi nonce
        $stringTime = date('Y-m-d H:i:s') . ':' . $this->secretKey;
        $outputRand = base64_encode(
            openssl_encrypt($stringTime, self::METHOD, $key, 0, $iv)
        );

        // Stage 2: encrypt payload pakai key baru (secret + nonce)
        $key    = hash('sha256', md5($this->secretKey . $outputRand));
        $output = base64_encode(
            openssl_encrypt($string, self::METHOD, $key, 0, $iv)
        );

        return $outputRand . ':' . $output;
    }
}
