<?php

declare(strict_types=1);

namespace App\Actions\DemoBook;

final class BulkAction
{
    /** @param list<int|string> $ids */
    public function handle(string $operation, array $ids): void
    {
        $actions = ['delete' => DeleteAction::class, 'restore' => RestoreAction::class, 'forceDelete' => ForceDeleteAction::class];
        abort_unless(isset($actions[$operation]), 422);

        app($actions[$operation])->handle($ids);
    }
}
