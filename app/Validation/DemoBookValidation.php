<?php

declare(strict_types=1);

namespace App\Validation;

use App\Demo\Library;
use App\Enums\Publication;
use Illuminate\Validation\Rule;

final class DemoBookValidation
{
    /** @return array<string,list<mixed>> */
    public static function rules(string $prefix = ''): array
    {
        return [
            $prefix . 'title'       => ['required', 'string', 'max:100'],
            $prefix . 'publication' => ['required', Rule::enum(Publication::class)],
            $prefix . 'shelf_id'    => ['required', 'integer', Rule::in(array_keys(Library::SHELVES))],
        ];
    }

    /** @return array<string,string> */
    public static function attributes(string $prefix = ''): array
    {
        return [$prefix . 'title' => 'Title', $prefix . 'publication' => 'Publication', $prefix . 'shelf_id' => 'Shelf'];
    }
}
