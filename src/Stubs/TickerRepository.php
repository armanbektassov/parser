<?php

declare(strict_types=1);


class TickerRepository
{
    public function findByID(int $id): Ticker
    {
        return new Ticker();
    }
}


