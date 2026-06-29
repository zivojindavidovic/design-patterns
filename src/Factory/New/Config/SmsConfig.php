<?php

namespace App\Factory\New\Config;

use RuntimeException;

final readonly class SmsConfig
{
    public function __construct(
        public string $sid,
        public string $token,
        public string $from,
    ) {}

    public static function fromEnv(): self
    {
        return new self(
            sid:   self::required('TWILIO_SID'),
            token: self::required('TWILIO_TOKEN'),
            from:  self::required('TWILIO_FROM'),
        );
    }

    private static function required(string $key): string
    {
        $value = $_ENV[$key] ?? null;
        if ($value === null || $value === '') {
            throw new RuntimeException("Missing required env var: {$key}");
        }
        return $value;
    }
}
