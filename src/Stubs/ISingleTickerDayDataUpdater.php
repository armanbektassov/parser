<?php


interface ISingleTickerDayDataUpdater
{
    public function setSourceStrategy(SourceStrategy $sourceStrategy): void;
    public function update(Ticker $ticker): void;
}