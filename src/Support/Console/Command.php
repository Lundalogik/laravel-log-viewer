<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Console;

use Illuminate\Console\Command as IlluminateCommand;
use Symfony\Component\Console\Helper\TableSeparator;

abstract class Command extends IlluminateCommand
{
    abstract public function handle();

    protected function tableSeparator(): TableSeparator
    {
        return new TableSeparator;
    }

    protected function frame(string $text): void
    {
        $line = '+' . str_repeat('-', strlen($text) + 4) . '+';
        $this->info($line);
        $this->info("|  $text  |");
        $this->info($line);
    }
}
