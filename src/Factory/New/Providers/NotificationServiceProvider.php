<?php

namespace App\Factory\New\Providers;

use App\DI\Container\Container;
use App\DI\Providers\ServiceProvider;
use App\Factory\New\Config\EmailConfig;
use App\Factory\New\Config\SmsConfig;
use App\Factory\New\Factory\EmailSender;
use App\Factory\New\Factory\NotificationSenderFactory;
use App\Factory\New\Factory\NotificationSenderFactoryInterface;
use App\Factory\New\Factory\NotificationSenderInterface;

class NotificationServiceProvider implements ServiceProvider
{
    public function register(Container $container): void
    {

        $container->singleton(EmailConfig::class, fn() => EmailConfig::fromEnv());
        $container->singleton(SmsConfig::class, fn() => SmsConfig::fromEnv());

        $container->bindMany(NotificationSenderInterface::class, EmailSender::class);
//        $container->bindMany(NotificationSenderInterface::class, SMSSender::class);
//        $container->bindMany(NotificationSenderInterface::class, SlackSender::class);
//        $container->bindMany(NotificationSenderInterface::class, PushSender::class);

        $container->singleton(
            NotificationSenderFactoryInterface::class,
            fn(Container $c) => new NotificationSenderFactory(
                $c->getAll(NotificationSenderInterface::class)
            )
        );

        /*
         * 'interface' => [
         * 'email'
         * 'push'
         */

        $container->singleton(
            NotificationSenderFactory::class,
            fn(Container $c) => $c->get(NotificationSenderFactoryInterface::class)
        );
    }
}
