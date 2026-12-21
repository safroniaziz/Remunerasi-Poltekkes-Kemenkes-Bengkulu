<?php

namespace App\Services\Siakad;

use RuntimeException;

class SiakadException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?string $siakadStatus = null,
        public readonly ?array $response = null,
    ) {
        parent::__construct($message);
    }
}
