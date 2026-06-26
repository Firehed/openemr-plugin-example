<?php

declare(strict_types=1);

use OpenEMR\PluginExample\Api\EchoController;
use OpenEMR\PluginExample\Api\HelloController;
use OpenEMR\PluginExample\Middleware\LoggingMiddleware;

return [
    HelloController::class,
    EchoController::class,
    LoggingMiddleware::class,
];
