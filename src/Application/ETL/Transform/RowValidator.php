<?php

declare(strict_types=1);

namespace Application\ETL\Transform;

final class RowValidator
{
    /** @param array<string,string> $row */
    public function isValid(array $row): bool
    {
        // add validation logic here

        return true;
    }
}


