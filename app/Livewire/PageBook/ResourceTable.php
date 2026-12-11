<?php

declare(strict_types=1);

namespace App\Livewire\PageBook;

use App\Demo\BookTable;

final class ResourceTable extends BookTable
{
    protected const string SCOPE = 'pagebook';

    protected const string VIEWS = 'livewire.page-book';
}
