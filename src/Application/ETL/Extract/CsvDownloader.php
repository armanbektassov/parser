<?php

declare(strict_types=1);

namespace Application\ETL\Extract;

use DateTimeImmutable;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;

class CsvDownloader
{
    private ClientInterface $httpClient;
    private string $baseUrlTemplate; // add to config
    private string $storageDir; // add to config

    public function __construct(ClientInterface $httpClient, string $baseUrlTemplate, string $storageDir)
    {
        $this->httpClient = $httpClient;
        $this->baseUrlTemplate = $baseUrlTemplate;
        $this->storageDir = rtrim($storageDir, '/');
    }

    /**
     * @throws GuzzleException
     */
    public function downloadForDate(DateTimeImmutable $date): string
    {
        $url = $this->buildUrl($date);
        $target = $this->buildTargetPath($date);

        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0775, true);
        }

        $response = $this->httpClient->request('GET', $url, ['http_errors' => false]);
        if ($response->getStatusCode() !== 200) {
            throw new \RuntimeException('Failed to download CSV: ' . $url);
        }
        file_put_contents($target, (string) $response->getBody());
        return $target;
    }

    private function buildUrl(DateTimeImmutable $date): string
    {
        // Example template: http://eodhd.com/dev-test/m2-daily-stock-txn-subscriber_%Y-%m-%d_000.csv
        $formatted = $date->format('Y-m-d');
        return str_replace(['%Y-%m-%d', '{date}'], $formatted, $this->baseUrlTemplate);
    }

    private function buildTargetPath(DateTimeImmutable $date): string
    {
        $formatted = $date->format('Y-m-d');
        return $this->storageDir . '/daily_eod_' . $formatted . '.csv';
    }
}


