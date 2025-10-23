<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Segments\SegmentRepository;
use App\Models\Segment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class SegmentRepositoryEloquent implements SegmentRepository
{
    public function list(array $filters, string $sortBy = 'id', string $sortDir = 'desc', int $perPage = 25): LengthAwarePaginator
    {
        $q = Segment::query()->select(['id','name','filter_json','created_at','updated_at']);

        if (!empty($filters['q'])) {
            $term = (string) $filters['q'];
            $q->where('name', 'like', "%{$term}%");
        }

        $allowed = ['id','name','created_at'];
        if (!in_array($sortBy, $allowed, true)) $sortBy = 'id';
        $sortDir = strtolower($sortDir) === 'asc' ? 'asc' : 'desc';

        $perPage = max(1, min($perPage, 100));

        return $q->orderBy($sortBy, $sortDir)->paginate($perPage);
    }
}
