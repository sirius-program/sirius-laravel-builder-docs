<?php

declare(strict_types=1);

namespace App\Livewire\PageBook;

use App\Actions\DemoBook\CreateAction;
use App\Models\DemoBook;
use App\Validation\DemoBookValidation;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.demo-layout')]
final class CreatePage extends Component
{
    /** @var array<string,mixed> */
    public array $form = [];

    public function mount(): void
    {
        Gate::authorize('create', DemoBook::class);
    }

    /** @return array<string,list<mixed>> */
    private function formRules(): array
    {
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

    public function saveCreate(): void
    {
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
            $this->dispatch('dialog:show', id: 'pagebook-write-failure');

            return;
        }

        session()->flash('pagebook-saved', 'create');
        $this->redirectRoute('demo.pages.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.page-book.create');
    }
}
