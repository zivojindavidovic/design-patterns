<?php

namespace App\DI\Providers;

use App\DI\Container\Container;

interface ServiceProvider
{
    public function register(Container $container): void;
}
