<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;

trait PaginatesTables
{
    protected function paginateTable(Builder $query, Request $request, int $defaultPerPage = 10): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', (string) $defaultPerPage);

        if ($perPage === 'all') {
            $total = (clone $query)->count();

            return new Paginator(
                $query->get(),
                $total,
                max($total, 1),
                1,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
        }

        $perPage = in_array((int) $perPage, [10, 25, 50], true) ? (int) $perPage : $defaultPerPage;

        return $query->paginate($perPage)->withQueryString();
    }
}
