<?php

declare(strict_types=1);

namespace Application\ETL\Load;

use Application\ETL\Transform\Dto\TickerRowDto;
use Domain\Repository\TickerRepository;
use Domain\Repository\FundamentalsRepository;
use Ticker;

class TickerLoader
{
    private TickerRepository $tickerRepo;
    private FundamentalsRepository $fundamentalsRepo;

    public function __construct(
        TickerRepository $tickerRepo,
        FundamentalsRepository $fundamentalsRepo
    ) {
        $this->tickerRepo = $tickerRepo;
        $this->fundamentalsRepo = $fundamentalsRepo;
    }

    public function upsert(TickerRowDto $dto): int
    {
        
        $tickerId = $this->tickerRepo->findIdBySymbol($dto->symbol);
        if ($tickerId === null) {
            $tickerId = $this->tickerRepo->create($dto->symbol);
        }

        // Сохраняем фундаментальные данные
        $this->fundamentalsRepo->upsert(
            $tickerId,
            $dto->date,
            $dto->marketCap,
            $dto->sharesOutstanding
        );

        return $tickerId;
    }
}


