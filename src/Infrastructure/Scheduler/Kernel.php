<?php

declare(strict_types=1);

namespace Infrastructure\Scheduler;

use Infrastructure\Console\ImportCommand;


final class Kernel
{
    private ImportCommand $command;

    public function __construct(ImportCommand $command)
    {
        $this->command = $command;
    }

    public function scheduleDaily(): void
    {
        // In Laravel: $schedule->command('etl:import')->dailyAt('06:00');
    }
}


