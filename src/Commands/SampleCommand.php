<?php

declare(strict_types=1);

namespace OpenEMR\PluginExample\Commands;

use Symfony\Component\Console\{
    Attribute\AsCommand,
    Command\Command,
    Output\OutputInterface,
};

#[AsCommand(name: 'example-plugin:sample-command')]
class SampleCommand
{
    public function __invoke(OutputInterface $output): int
    {
        $output->writeln('Sample command ran');
        return Command::SUCCESS;
    }
}
