<?php

namespace App\Factory\New\Factory;

use App\Factory\New\Enums\NotificationType;

interface NotificationSenderInterface
{
    public NotificationType $channel {
        get;
    }

    public function send(array $data): void;
}