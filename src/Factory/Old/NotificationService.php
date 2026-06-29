<?php

namespace App\Factory\Old;

class NotificationService
{
    public function send(string $type, array $data): void
    {
        if ($type === 'email') {
            $mailer = new \Swift_Mailer(
                (new \Swift_SmtpTransport('smtp.mailtrap.io', 2525))
                    ->setUsername($_ENV['MAIL_USER'])
                    ->setPassword($_ENV['MAIL_PASS'])
            );

            $message = (new \Swift_Message($data['subject']))
                ->setFrom([$data['from'] ?? 'noreply@kancelarko.rs' => 'Kancelarko'])
                ->setTo([$data['to']])
                ->setBody($data['body'], 'text/html');

            $mailer->send($message);

            file_put_contents(
                storage_path('logs/notifications.log'),
                date('Y-m-d H:i:s') . " [EMAIL] Sent to {$data['to']}\n",
                FILE_APPEND
            );
        } elseif ($type === 'sms') {
            $client = new \Twilio\Rest\Client(
                $_ENV['TWILIO_SID'],
                $_ENV['TWILIO_TOKEN']
            );

            $client->messages->create($data['to'], [
                'from' => $_ENV['TWILIO_FROM'],
                'body' => $data['body'],
            ]);

            file_put_contents(
                storage_path('logs/notifications.log'),
                date('Y-m-d H:i:s') . " [SMS] Sent to {$data['to']}\n",
                FILE_APPEND
            );
        } elseif ($type === 'slack') {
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
        } elseif ($type === 'push') {
            $ch = curl_init('https://fcm.googleapis.com/fcm/send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'to'           => $data['device_token'],
                'notification' => [
                    'title' => $data['subject'],
                    'body'  => $data['body'],
                ],
            ]));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: key=' . $_ENV['FCM_SERVER_KEY'],
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_exec($ch);
            curl_close($ch);

            file_put_contents(
                storage_path('logs/notifications.log'),
                date('Y-m-d H:i:s') . " [PUSH] Sent to {$data['device_token']}\n",
                FILE_APPEND
            );
        } else {
            throw new \InvalidArgumentException("Unknown notification type: $type");
        }
    }
}