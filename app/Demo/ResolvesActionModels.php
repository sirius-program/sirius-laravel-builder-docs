<?php

declare(strict_types=1);

namespace App\Demo;

use App\Models\DemoBook;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

trait ResolvesActionModels
{
    /**
     * @param  Builder<DemoBook>  $query
     * @param  int|string|array<array-key,mixed>  $key
     * @return Collection<int,DemoBook>
     */
    protected function resolveModels(Builder $query, int|string|array $key): Collection
    {
        $query->lockForUpdate();

        if (!is_array($key)) {
            abort_if($key === '', 422);

            return $query->getModel()->newCollection([$query->findOrFail($key)]);
        }

        foreach ($key as $id) {
            abort_unless(is_int($id) || (is_string($id) && $id !== ''), 422);
        }

        abort_unless($key !== [] && count(array_unique($key, SORT_STRING)) === count($key), 422);

        $models = $query->whereKey($key)
            ->orderBy($query->getModel()->getQualifiedKeyName())
            ->get();

        abort_unless($models->count() === count($key) && array_diff($key, $models->modelKeys()) === [], 422);

        return $models;
    }
}
