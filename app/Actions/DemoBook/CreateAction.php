<?php

declare(strict_types=1);

namespace App\Actions\DemoBook;

use App\Models\DemoBook;
use App\Validation\DemoBookValidation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

final class CreateAction
{
    /** @param array<string,mixed> $input */
    public function handle(array $input): DemoBook
    {
        $model = new DemoBook;

        try {
            return $model->getConnection()->transaction(static function () use ($model, $input): DemoBook {
                $book = $model;

                Gate::authorize('create', DemoBook::class);

                $input = Validator::make(
                    $input,
                    DemoBookValidation::rules(),
                    [],
                    DemoBookValidation::attributes(),
                )->validate();

                $attributes = [
                    'title'       => $input['title'],
                    'publication' => $input['publication'],
                    'shelf_id'    => (int) $input['shelf_id'],
                ];

                $book = $model->newQuery()->create($attributes);
                if (!$book->wasRecentlyCreated) {
                    throw new \RuntimeException(__('sirius-crud.failed'));
                }

                return $book;
            });
        } catch (\PDOException $exception) {
            throw new \RuntimeException(__('sirius-crud.failed_operate', ['operation' => strtolower(__('create')), 'subject' => __('pageBook')]), $exception->getCode(), previous: $exception);
        }
    }
}
