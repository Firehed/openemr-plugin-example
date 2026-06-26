<?php

declare(strict_types=1);

namespace OpenEMR\PluginExample;

use OpenEMR\Plugin\ApiPluginInterface;
use OpenEMR\Plugin\CliPluginInterface;
use OpenEMR\Plugin\DatabasePluginInterface;
use OpenEMR\PluginExample\Api\EchoController;
use OpenEMR\PluginExample\Api\HelloController;
use OpenEMR\PluginExample\Middleware\LoggingMiddleware;
use Slim\Routing\RouteCollectorProxy;

class Bootstrap implements ApiPluginInterface, CliPluginInterface, DatabasePluginInterface
{
    public static function getConfigFiles(): array
    {
        return [
            'config/commands.php',
            'config/api.php',
        ];
    }

    public static function getCommandClasses(): array
    {
        return [
            Commands\SampleCommand::class,
        ];
    }

    public static function getMigrationsPaths(): array
    {
        return [
            'OpenEMR\PluginExample\Migrations' => 'src/Migrations',
        ];
    }

    public static function registerRoutes(RouteCollectorProxy $routes): void
    {
        $routes->get('/example/hello', HelloController::class);

        $routes->get('/example/echo/{message}', EchoController::class)
            ->add(LoggingMiddleware::class);
    }
}
