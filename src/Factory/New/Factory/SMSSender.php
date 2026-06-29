<?php

namespace App\Factory\New\Factory;

use App\Factory\New\Config\SmsConfig;
use App\Factory\New\Enums\NotificationType;
use Twilio\Exceptions\TwilioException;
use Twilio\Rest\Client;

class SMSSender implements NotificationSenderInterface
{
    public NotificationType $channel {
        get => NotificationType::SMS;
    }

    public function __construct(private SmsConfig $config)
    {
    }

    /**
     * @throws TwilioException
     */
    function send(array $data): void
    {
        $client = new Client($this->config->sid, $this->config->token);

        $client->messages->create($data['to'], [
            'from' => $this->config->from,
            'body' => $data['body'],
        ]);

        $logFile = __DIR__ . '/../../../storage/logs/notifications.log';
        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0777, true);
        }

        file_put_contents(
            $logFile,
            date('Y-m-d H:i:s') . " [SMS] Sent to {$data['to']}\n",
            FILE_APPEND
        );
    }
}
