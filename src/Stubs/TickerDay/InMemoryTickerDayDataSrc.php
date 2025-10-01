<?php

namespace TickerDay;

use Application\ETL\Transform\Dto\TickerRowDto;
use Ticker;
use TickerDayDataSrc;

class InMemoryTickerDayDataSrc implements TickerDayDataSrc
{
    public function __construct(TickerRowDto $tickerRowDto)
    {
        $this->tickerRowDto = $tickerRowDto;
    }

    /** @return array{Date,Open,High,Low,Close,Volume,Adj_Close} * */
    public function getData(Ticker $ticker, $startDate, $endDate = null): array
    {
        // get from $this->tickerRowDto
    }
}