<?php

namespace App\Factory\New\Factory;

use App\Factory\New\Enums\NotificationType;

class SlackSender implements NotificationSenderInterface
{
    public NotificationType $channel {
        get => NotificationType::SLACK;
    }

    function send(array $data): void
    {
        $payload = json_encode([
            'channel'  => $data['channel'],
            'text'     => $data['body'],
            'username' => 'Kancelarko Bot',
        ]);

        $ch = curl_init($_ENV['SLACK_WEBHOOK_URL']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        curl_close($ch);

        file_put_contents(
            storage_path('logs/notifications.log'),
            date('Y-m-d H:i:s') . " [SLACK] Sent to {$data['channel']}\n",
            FILE_APPEND
        );
    }
}