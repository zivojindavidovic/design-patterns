<?php

namespace App\Factory\New\Config;

use RuntimeException;

final readonly class EmailConfig
{
    public function __construct(
        public string $host,
        public string $username,
        public string $password,
        public int $port,
        public string $sendFromEmail,
        public string $sendFromName,
    ) {}

    public static function fromEnv(): self
    {
        return new self(
            host: self::required('SMTP_HOST'),
            username: self::required('SMTP_USERNAME'),
            password: self::required('SMTP_PASSWORD'),
            port: (int) self::required('SMTP_PORT'),
            sendFromEmail: self::required('SMTP_SEND_FROM_EMAIL'),
            sendFromName: $_ENV['SMTP_SEND_FROM_NAME'] ?? 'No-Reply',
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