<?php

declare(strict_types=1);

final class SingleTickerDayDataUpdater implements ISingleTickerDayDataUpdater
{
    public function setSourceStrategy(SourceStrategy $sourceStrategy): void
    {}

    public function update(Ticker $ticker): void
    {}
}