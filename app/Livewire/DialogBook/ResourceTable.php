<?php

declare(strict_types=1);

namespace App\Livewire\DialogBook;

use App\Demo\BookTable;

final class ResourceTable extends BookTable
{
    protected const string SCOPE = 'dialogbook';

    protected const string VIEWS = 'livewire.dialog-book';
}
