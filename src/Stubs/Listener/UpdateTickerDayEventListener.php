<?php

namespace Listener;

use Domain\Event\UpdateTickerDayEvent;
use GivenSourceStrategy;
use ISingleTickerDayDataUpdater;
use TickerDay\InMemoryTickerDayDataSrc;
use TickerRepository;

class UpdateTickerDayEventListener
{
    private ISingleTickerDayDataUpdater $singleTickerDayDataUpdater;
    private TickerRepository $tickerRepository;

    public function __construct(
        ISingleTickerDayDataUpdater $singleTickerDayDataUpdater,
        TickerRepository $tickerRepository
    )
    {
        $this->singleTickerDayDataUpdater = $singleTickerDayDataUpdater;
        $this->tickerRepository = $tickerRepository;
    }

    public function handle(UpdateTickerDayEvent $event): void
    {

        // Создаем источник данных для этого тикера
        $dataSource = new InMemoryTickerDayDataSrc($event->dto);
        $strategy = new GivenSourceStrategy([$dataSource]);

        // Устанавливаем стратегию для обновления
        $this->singleTickerDayDataUpdater->setSourceStrategy($strategy);

        $ticker = $this->tickerRepository->findByID($event->ticker);

        // Обновляем данные напрямую по tickerId
        $this->singleTickerDayDataUpdater->update($ticker);
    }
}