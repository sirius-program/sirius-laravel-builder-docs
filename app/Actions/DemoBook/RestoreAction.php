<?php

declare(strict_types=1);

namespace App\Actions\DemoBook;

use App\Demo\ResolvesActionModels;
use App\Models\DemoBook;
use Illuminate\Support\Facades\Gate;

final class RestoreAction
{
    use ResolvesActionModels;

    /** @param int|string|array<array-key,mixed> $key */
    public function handle(int|string|array $key): void
    {
        $model = new DemoBook;

        try {
            $model->getConnection()->transaction(function () use ($model, $key): void {
                $rows = $this->resolveModels($model->newQuery()->onlyTrashed(), $key);

                foreach ($rows as $book) {
                    Gate::authorize('restore', $book);

                    if (!$book->restore()) {
                        throw new \RuntimeException(__('sirius-crud.failed'));
                    }
                }
            });
        } catch (\PDOException $exception) {
            throw new \RuntimeException(__('sirius-crud.failed_operate', ['operation' => strtolower(__('restore')), 'subject' => __('pageBook')]), $exception->getCode(), previous: $exception);
        }
    }
}
