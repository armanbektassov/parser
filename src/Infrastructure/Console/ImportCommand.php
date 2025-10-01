<?php

declare(strict_types=1);

namespace Infrastructure\Console;

use Application\Etl\ImportService;
use DateTimeImmutable;
use Exception;
use GuzzleHttp\Exception\GuzzleException;

final class ImportCommand
{
    private ImportService $service;

    public function __construct(ImportService $service)
    {
        $this->service = $service;
    }

    /**
     * @throws Exception
     * @throws GuzzleException
     */
    public function handle(?string $dateArg = null): int
    {
        $date = $dateArg ? new DateTimeImmutable($dateArg) : new DateTimeImmutable('yesterday');
        $this->service->run($date);
        return 0;
    }
}


