<?php

namespace App\Services;

use App\Domain\Segments\SegmentRepository;
use App\Domain\Segments\UserSegmentRepository;
use Illuminate\Pagination\LengthAwarePaginator;

final class SegmentService {

    public function __construct(
        private UserSegmentRepository $userRepo,
        private SegmentRepository $segments
    ) {}
    public function index($request): LengthAwarePaginator
    {
        $filters = ['q' => $request->input('q')];
        $sortBy  = (string) $request->input('sort_by', 'id');
        $sortDir = (string) $request->input('sort_dir', 'desc');
        $perPage = (int) $request->input('per_page', 25);

        return $this->segments->list($filters, $sortBy, $sortDir, $perPage);
    }

    public function preview(array $filter): array
    {
        return [
            'total_recipients' => $this->userRepo->count($filter),
            'sample'           => $this->userRepo->sample($filter, 20),
        ];
    }

    public function count(array $filter): int
    {
        return $this->userRepo->count($filter);
    }
}
