<?php

namespace App\Domain\Segments;

use Illuminate\Support\Collection;

interface UserSegmentRepository
{
    public function count(array $filter): int;

    public function sample(array $filter, int $k = 20): Collection;

    public function cursorIds(array $filter): iterable;
}
