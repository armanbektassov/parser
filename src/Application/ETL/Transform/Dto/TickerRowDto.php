<?php

declare(strict_types=1);

namespace Application\ETL\Transform\Dto;

use DateTimeImmutable;

final class TickerRowDto
{
    public string $symbol;
    public DateTimeImmutable $date;
    public ?float $marketCap;
    public ?int $sharesOutstanding;

    public function __construct(
        string $symbol,
        DateTimeImmutable $date,
        ?float $marketCap = null,
        ?int $sharesOutstanding = null
    ) {
        $this->symbol = $symbol;
        $this->date = $date;
        $this->marketCap = $marketCap;
        $this->sharesOutstanding = $sharesOutstanding;
    }
}


