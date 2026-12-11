<?php

declare(strict_types=1);

namespace App\Livewire\PageBook;

use App\Models\DemoBook;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.demo-layout')]
final class IndexPage extends Component
{
    public function mount(): void
    {
        Gate::authorize('viewAny', DemoBook::class);
    }

    public function render(): View
    {
        return view('livewire.page-book.index');
    }
}
