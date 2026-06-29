<?php

namespace App\Factory\New\Factory;

use App\Factory\New\Enums\NotificationType;

class PushSender implements NotificationSenderInterface
{
    public NotificationType $channel {
        get => NotificationType::PUSH;
    }

    public function send(array $data): void
    {
    }
}