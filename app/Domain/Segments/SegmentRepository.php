<?php

namespace App\Domain\Segments;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SegmentRepository
{
    public function list(array $filters, string $sortBy = 'id', string $sortDir = 'desc', int $perPage = 25): LengthAwarePaginator;
}
