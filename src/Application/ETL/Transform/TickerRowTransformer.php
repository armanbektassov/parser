<?php

declare(strict_types=1);

namespace Application\ETL\Transform;

use Application\Etl\Transform\Dto\TickerRowDto;
use Exception;

final class TickerRowTransformer
{
    /** @param array<string,string> $row
     * @throws Exception
     */
    public function transform(array $row): TickerRowDto
    {
        return new TickerRowDto(
        );
    }
}


