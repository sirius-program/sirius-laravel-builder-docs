<?php

declare(strict_types=1);

namespace App\Livewire\DialogBook;

use App\Actions\DemoBook\CreateAction;
use App\Actions\DemoBook\UpdateAction;
use App\Demo\Library;
use App\Models\DemoBook;
use App\Validation\DemoBookValidation;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.demo-layout')]
final class IndexPage extends Component
{
    #[Locked]
    public int|string|null $dialogBookKey = null;

    /** @var array<string,mixed>|null */
    public ?array $form = null;

    public function mount(): void
    {
        Gate::authorize('viewAny', DemoBook::class);
    }

    /** @return array<string,list<mixed>> */
    private function formRules(): array
    {
        if ($this->formMode === null) {
            return [];
        }

        if ($this->dialogBookKey !== null) {
            $dialogBook = DemoBook::query()->findOrFail($this->dialogBookKey);
            Gate::authorize('update', $dialogBook);

            return DemoBookValidation::rules('form.');
        }

        Gate::authorize('create', DemoBook::class);

        return DemoBookValidation::rules('form.');
    }

    public function updatedForm(mixed $value, ?string $field = null): void
    {
        if ($field === null) {
            $this->validateForm();

            return;
        }

        $this->validateOnly('form.' . $field, $this->formRules(), attributes: DemoBookValidation::attributes('form.'));
    }

    public function validateForm(): void
    {
        if ($this->formRules() !== []) {
            $this->validate($this->formRules(), attributes: DemoBookValidation::attributes('form.'));
        }
    }

    #[Locked]
    public ?string $formMode = null;

    #[Locked]
    public int $formCycle = 0;

    public function closeForm(): void
    {
        $this->formMode = null;
        $this->dialogBookKey = null;
        $this->form = null;
        $this->resetValidation();
    }

    public function openCreate(): void
    {
        Gate::authorize('create', DemoBook::class);

        $this->closeForm();
        $this->form = [];
        $this->formCycle++;
        $this->formMode = 'create';
    }

    public function saveCreate(): void
    {
        abort_unless($this->formMode === 'create', 403);
        $this->validateForm();

        try {
            app(CreateAction::class)->handle($this->form);
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError('form.' . $field, $message);
                }
            }

            return;
        } catch (AuthorizationException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            report($exception);
            $this->dispatch('dialog:show', id: 'dialogbook-write-failure');

            return;
        }

        $this->closeForm();
        $this->dispatch('dialog:hide', id: 'dialogbook-form');
        $this->dispatch('table:refresh.dialogbook-table');
        $this->dispatch('toast:show', id: 'dialogbook-create');
    }

    private function fillForm(DemoBook $book): void
    {
        $this->form = ['title' => $book->title, 'publication' => $book->publication->value, 'shelf_id' => (string) $book->shelf_id];
    }

    public function openUpdate(int|string $key): void
    {
        $dialogBook = DemoBook::query()->findOrFail($key);
        Gate::authorize('update', $dialogBook);

        $this->closeForm();
        $this->dialogBookKey = $key;
        $this->fillForm($dialogBook);
        $this->formCycle++;
        $this->formMode = 'update';
    }

    public function saveUpdate(): void
    {
        abort_unless($this->formMode === 'update', 403);
        $this->validateForm();

        try {
            app(UpdateAction::class)->handle($this->dialogBookKey, $this->form);
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError('form.' . $field, $message);
                }
            }

            return;
        } catch (AuthorizationException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            report($exception);
            $this->dispatch('dialog:show', id: 'dialogbook-write-failure');

            return;
        }

        $this->closeForm();
        $this->dispatch('dialog:hide', id: 'dialogbook-form');
        $this->dispatch('table:refresh.dialogbook-table');
        $this->dispatch('toast:show', id: 'dialogbook-update');
    }

    #[Locked]
    public int|string|null $detailKey = null;

    public function showDetail(int|string $key): void
    {
        $this->detailKey = $key;
    }

    public function closeDetail(): void
    {
        $this->detailKey = null;
    }

    /** @return list<array{label:string,value:string}> */
    #[Computed]
    public function details(): array
    {
        $dialogBook = DemoBook::withTrashed()->findOrFail($this->detailKey);
        Gate::authorize('view', $dialogBook);

        return [['label' => 'Title', 'value' => $dialogBook->title], ['label' => 'Publication', 'value' => $dialogBook->publication->name], ['label' => 'Shelf', 'value' => Library::SHELVES[$dialogBook->shelf_id]]];
    }

    public function render(): View
    {
        return view('livewire.dialog-book.index');
    }
}
