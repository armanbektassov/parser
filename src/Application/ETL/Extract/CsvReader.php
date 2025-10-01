<?php

declare(strict_types=1);

namespace Application\ETL\Extract;

use Generator;

final class CsvReader
{
    /**
     * @return Generator<int, array<string,string>>
     */
    public function iterate(string $path): Generator
    {
        if (!is_file($path)) {
            throw new \InvalidArgumentException('File not found: ' . $path);
        }
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new \RuntimeException('Cannot open file: ' . $path);
        }
        try {
            $header = null;
            $index = 0;
            while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                if ($header === null) {
                    $header = $row;
                    continue;
                }
                $assoc = [];
                foreach ($header as $i => $column) {
                    $assoc[$column] = $row[$i] ?? '';
                }
                yield $index => $assoc;
                $index++;
            }
        } finally {
            fclose($handle);
        }
    }
}


