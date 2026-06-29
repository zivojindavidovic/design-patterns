<?php

namespace App\Factory\New\Factory;

use App\Factory\New\Enums\NotificationType;
use LogicException;

final class NotificationSenderFactory implements NotificationSenderFactoryInterface
{
    private array $senders = [];

    public function __construct(iterable $senders)
    {
        foreach ($senders as $sender) {
            $key = $sender->channel->value;

            if (isset($this->senders[$key])) {
                throw new LogicException("Duplikat sendera za kanal: {$key}");
            }

            $this->senders[$key] = $sender;
        }
    }

    public function make(string $channel): NotificationSenderInterface
    {
        $type = NotificationType::from($channel);

        return $this->senders[$type->value]
            ?? throw new \InvalidArgumentException("Nema sendera za kanal: {$channel}");
    }
}