<?php

use App\Factory\Old\NotificationService;

$notifier = new NotificationService();

$notifier->send('email', [
    'to'      => 'korisnik@firma.rs',
    'subject' => 'Vaša eFaktura je potvrđena',
    'body'    => '<p>Faktura #1234 je uspešno potvrđena.</p>',
]);

$notifier->send('sms', [
    'to'   => '+38163000000',
    'body' => 'Faktura #1234 je potvrđena.',
]);

$notifier->send('slack', [
    'channel' => '#fakture-alerts',
    'body'    => 'Nova faktura #1234 čeka odobrenje.',
]);

$notifier->send('push', [
    'device_token' => 'abc123xyz',
    'subject'      => 'Nova faktura',
    'body'         => 'Faktura #1234 čeka odobrenje.',
]);
