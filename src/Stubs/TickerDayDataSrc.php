<?php

declare(strict_types=1);

interface TickerDayDataSrc
{
    public function getData(Ticker $ticker, $startDate, $endDate = null): array;
}