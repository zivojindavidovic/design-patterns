<?php

namespace App\Factory\New\Factory;

use App\Factory\New\Config\EmailConfig;
use App\Factory\New\Enums\NotificationType;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

final class EmailSender implements NotificationSenderInterface
{
    public NotificationType $channel {
        get => NotificationType::EMAIL;
    }

    public function __construct(private EmailConfig $config)
    {
    }

    /**
     * @throws TransportExceptionInterface
     */
    function send(array $data): void
    {
        $mailer = new Mailer(
            new EsmtpTransport($this->config->host, $this->config->port)
                ->setUsername($this->config->username)
                ->setPassword($this->config->password)
        );

        $email = new Email()
            ->from(new Address($this->config->sendFromEmail, $this->config->sendFromName))
            ->to($data['to'])
            ->subject($data['subject'])
            ->html($data['body']);

        $mailer->send($email);
    }
}
