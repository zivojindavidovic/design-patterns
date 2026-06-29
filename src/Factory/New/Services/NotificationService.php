<?php

namespace App\Factory\New\Services;

use App\Factory\New\Factory\NotificationSenderFactoryInterface;

final readonly class NotificationService
{
    public function __construct(private NotificationSenderFactoryInterface $factory)
    {
    }

    public function send(string $channel, array $data): void
    {
        $sender = $this->factory->make($channel);
        $sender->send($data);
    }
}