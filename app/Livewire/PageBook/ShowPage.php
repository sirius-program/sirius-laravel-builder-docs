<?php

declare(strict_types=1);

namespace App\Livewire\PageBook;

use App\Demo\Library;
use App\Models\DemoBook;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.demo-layout')]
final class ShowPage extends Component
{
    public function mount(DemoBook $pageBook): void
    {
        Gate::authorize('view', $pageBook);
        $this->detailKey = $pageBook->getKey();
    }

    #[Locked]
    public int|string|null $detailKey = null;

    /** @return list<array{label:string,value:string}> */
    #[Computed]
    public function details(): array
    {
        $pageBook = DemoBook::withTrashed()->findOrFail($this->detailKey);
        Gate::authorize('view', $pageBook);

        return [['label' => 'Title', 'value' => $pageBook->title], ['label' => 'Publication', 'value' => $pageBook->publication->name], ['label' => 'Shelf', 'value' => Library::SHELVES[$pageBook->shelf_id]]];
    }

    public function render(): View
    {
        return view('livewire.page-book.show');
    }
}
