<?php

declare(strict_types=1);

namespace OpenEMR\PluginExample;

use OpenEMR\Modules\CliModuleInterface;

class Bootstrap implements CliModuleInterface
{
    public static function getConfigFiles(): array
    {
        return [];
    }

    public static function getCommandClasses(): array
    {
        return [];
    }
}
