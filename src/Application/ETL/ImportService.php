<?php

declare(strict_types=1);

namespace Application\ETL;

use Application\ETL\Extract\CsvDownloader;
use Application\ETL\Extract\CsvReader;
use Application\ETL\Transform\RowValidator;
use Application\ETL\Transform\TickerRowTransformer;
use Application\ETL\Load\TickerLoader;
use DateTimeImmutable;
use Domain\Event\UpdateTickerDayEvent;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Event;

final class ImportService
{
    private CsvDownloader $downloader;
    private CsvReader $reader;
    private RowValidator $validator;
    private TickerRowTransformer $transformer;
    private TickerLoader $loader;

    public function __construct(
        CsvDownloader               $downloader,
        CsvReader                   $reader,
        RowValidator                $validator,
        TickerRowTransformer        $transformer,
        TickerLoader                $loader
    )
    {
        $this->downloader = $downloader;
        $this->reader = $reader;
        $this->validator = $validator;
        $this->transformer = $transformer;
        $this->loader = $loader;
    }

    /**
     * @throws GuzzleException
     * @throws Exception
     */
    public function run(DateTimeImmutable $date): void
    {
        $csvPath = $this->downloader->downloadForDate($date);
        foreach ($this->reader->iterate($csvPath) as $rowIndex => $row) {
            if (!$this->validator->isValid($row)) {
                // Skip or log
                continue;
            }
            $dto = $this->transformer->transform($row);
            $tickerId = $this->loader->upsert($dto);

            //we can add it to the queue
            Event::dispatch(new UpdateTickerDayEvent($tickerId, $dto));
        }
    }
}


