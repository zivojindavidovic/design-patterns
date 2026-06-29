<?php

namespace App\Factory\New\Factory;

interface NotificationSenderFactoryInterface
{
    public function make(string $channel): NotificationSenderInterface;
}