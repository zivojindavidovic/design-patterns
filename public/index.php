<?php

use App\DI\Container\Container;
use App\Factory\New\Providers\NotificationServiceProvider;
use App\Factory\New\Services\NotificationService;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$container = new Container();

new NotificationServiceProvider()->register($container);

try {
    $request = $_REQUEST;

    /** @var NotificationService $notificationService */
    $notificationService = $container->get(NotificationService::class);

    $notificationService->send($request['channel'], $request['data']);
} catch (ReflectionException $e) {
    echo $e->getMessage();
}
