<?php

namespace App\Factory\New\Enums;

enum NotificationType: string
{
    case PUSH = 'push';
    case SLACK = 'slack';
    case EMAIL = 'email';
    case SMS = 'sms';
}
