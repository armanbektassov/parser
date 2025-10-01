<?php

declare(strict_types=1);

namespace Domain\Repository;

use Ticker;

interface TickerRepository
{
    public function findIdBySymbol(string $symbol): int;

    public function create(string $symbol, ?string $exchangeCode = null): int;
}


