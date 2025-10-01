<?php

declare(strict_types=1);

namespace Domain\Event;

use Application\ETL\Transform\Dto\TickerRowDto;

class UpdateTickerDayEvent
{
    public int $ticker;
    public TickerRowDto $dto;

    public function __construct(
        int $ticker,
        TickerRowDto $dto
    )
    {
        $this->dto = $dto;
        $this->ticker = $ticker;
    }
}
