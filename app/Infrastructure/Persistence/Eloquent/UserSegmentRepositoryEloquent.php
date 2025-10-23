<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Segments\UserSegmentRepository;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class UserSegmentRepositoryEloquent implements UserSegmentRepository
{
    public function count(array $filter): int
    {
        $base = $this->baseQuery($filter)->distinct();
        return (clone $base)->count('users.id');
    }

    public function sample(array $filter, int $k = 20): Collection
    {
        $base = $this->baseQuery($filter)->distinct();

        $reservoir = [];
        $i = 0;
        foreach ((clone $base)->orderBy('users.id')->lazyById(10000, 'users.id') as $row) {
            $i++;
            $uid = (int) $row->id;
            if (count($reservoir) < $k) { $reservoir[] = $uid; }
            else { $j = random_int(1, $i); if ($j <= $k) $reservoir[$j-1] = $uid; }
        }

        return empty($reservoir)
            ? collect()
            : User::whereIn('id', $reservoir)->get(['id','name','email']);
    }

    public function cursorIds(array $filter): iterable
    {
        $base = $this->baseQuery($filter)->distinct();
        foreach ($base->orderBy('users.id')->lazyById(10000, 'users.id') as $row) {
            yield (int) $row->id;
        }
    }

    private function baseQuery(array $filter): Builder
    {
        $q = User::query()->select('users.id')->distinct();

        // --- User filters
        if ($u = $filter['user'] ?? null) {
            if (array_key_exists('email_verified', $u)) {
                $q->where('users.email_verified', (bool)$u['email_verified']);
            }
            if (array_key_exists('marketing_opt_in', $u)) {
                $q->where('users.marketing_opt_in', (bool)$u['marketing_opt_in']);
            }
            if (!empty($u['last_active_between'])) {
                $q->whereBetween('users.last_active_at', [
                    $u['last_active_between']['from'], $u['last_active_between']['to']
                ]);
            }
            if (!empty($u['registered_between'])) {
                $q->whereBetween('users.created_at', [
                    $u['registered_between']['from'], $u['registered_between']['to']
                ]);
            }
        }

        $needJoin = !empty($filter['product']) || !empty($filter['relation']);
        if ($needJoin) {
            $q->join('user_products as up', 'up.user_id', '=', 'users.id')
                ->join('products as p', 'p.id', '=', 'up.product_id');

            if ($rel = $filter['relation']['type'] ?? null) {
                $q->whereIn('up.relation', $rel);
            }

            if ($p = $filter['product'] ?? null) {
                if (!empty($p['category_ids'])) {
                    $q->whereIn('p.category_id', $p['category_ids']);
                }
                if (!empty($p['status'])) {
                    $q->whereIn('p.status', $p['status']);
                }
                if (!empty($p['price_between'])) {
                    $q->whereBetween('p.price', [$p['price_between']['min'], $p['price_between']['max']]);
                }
                if (array_key_exists('stock', $p)) {
                    if (array_key_exists('out', $p['stock'])) {
                        $q->where('p.stock_out', (bool)$p['stock']['out']);
                    }
                    if (array_key_exists('low', $p['stock'])) {
                        $q->where('p.stock_low', (bool)$p['stock']['low']);
                    }
                }
            }
        }

        $q->leftJoin('unsubscribes as ub', 'ub.user_id', '=', 'users.id')
            ->whereNull('ub.user_id');

        return $q;
    }
}
