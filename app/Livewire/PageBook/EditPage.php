<?php

declare(strict_types=1);

namespace App\Livewire\PageBook;

use App\Actions\DemoBook\UpdateAction;
use App\Models\DemoBook;
use App\Validation\DemoBookValidation;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.demo-layout')]
final class EditPage extends Component
{
    #[Locked]
    public int|string|null $pageBookKey = null;

    /** @var array<string,mixed> */
    public array $form = [];

    public function mount(DemoBook $pageBook): void
    {
        Gate::authorize('update', $pageBook);
        $this->pageBookKey = $pageBook->getKey();
        $this->fillForm($pageBook);
    }

    /** @return array<string,list<mixed>> */
    private function formRules(): array
    {
        if ($this->pageBookKey !== null) {
            $pageBook = DemoBook::query()->findOrFail($this->pageBookKey);
            Gate::authorize('update', $pageBook);

            return DemoBookValidation::rules('form.');
        }

        return [];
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

    private function fillForm(DemoBook $book): void
    {
        $this->form = ['title' => $book->title, 'publication' => $book->publication->value, 'shelf_id' => (string) $book->shelf_id];
    }

    public function saveUpdate(): void
    {
        $this->validateForm();

        try {
            app(UpdateAction::class)->handle($this->pageBookKey, $this->form);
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
            $this->dispatch('dialog:show', id: 'pagebook-write-failure');

            return;
        }

        session()->flash('pagebook-saved', 'update');
        $this->redirectRoute('demo.pages.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.page-book.edit');
    }
}
