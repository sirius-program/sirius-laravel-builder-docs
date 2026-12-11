<?php

declare(strict_types=1);

namespace App\Demo;

use App\Enums\Publication;
use App\Models\DemoBook;
use Illuminate\Support\Facades\DB;

final class Library
{
    public const array SHELVES = [1 => 'Reference', 2 => 'Fiction', 3 => 'Travel'];

    public static function key(): string
    {
        return hash('sha256', session()->getId());
    }

    public static function open(): void
    {
        if (!session()->has('demo.library')) {
            self::reset();
        }
    }

    public static function reset(): void
    {
        DB::transaction(static function (): void {
            DemoBook::withTrashed()->where('library', self::key())->forceDelete();
            DemoBook::create(['title' => 'Field Notes', 'publication' => Publication::Published, 'shelf_id' => 3]);
            DemoBook::create(['title' => 'A Pocket Atlas', 'publication' => Publication::Draft, 'shelf_id' => 1]);
        });
        session()->put('demo.library', true);
    }
}
