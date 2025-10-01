<?php

declare(strict_types=1);

namespace Domain\Repository;

use DateTimeImmutable;

interface FundamentalsRepository
{
    public function upsert(int $tickerId, DateTimeImmutable $date, ?float $marketCap, ?int $sharesOutstanding): void;
}


