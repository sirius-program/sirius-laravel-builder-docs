<?php

declare(strict_types=1);

namespace App\Demo;

use App\Actions\DemoBook\BulkAction;
use App\Actions\DemoBook\DeleteAction;
use App\Actions\DemoBook\ForceDeleteAction;
use App\Actions\DemoBook\RestoreAction;
use App\Enums\Publication;
use App\Models\DemoBook;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Sirius\Ui\Livewire\Table;
use Sirius\Ui\Table\Column;
use Sirius\Ui\Table\Filter;
use Sirius\Ui\Table\RowNumberColumn;

/** @extends Table<DemoBook> */
abstract class BookTable extends Table
{
    protected const string SCOPE = '';

    protected const string VIEWS = '';

    protected function columns(): array
    {
        return [
            new RowNumberColumn('No.', width: '50px', style: 'text-align: center'),
            new Column('title', 'Title', searchable: true, sortable: true),
            new Column('publication', 'Publication', sortable: true, format: static fn ($value): string => $value->name),
            new Column('shelf_id', 'Shelf', sortable: true, format: static fn ($value): string => Library::SHELVES[$value]),
            new Column('_actions', 'Actions', view: static::VIEWS . '.row-actions', width: '160px', style: 'text-align: center'),
        ];
    }

    protected function filters(): array
    {
        return [
            new Filter('field_title', 'Title', static fn (Builder $query, string $value) => $query->whereLike('title', '%' . $value . '%')),
            new Filter('publication', 'Publication', static fn (Builder $query, string $value) => $query->where('publication', $value), type: 'select', options: array_column(Publication::cases(), 'name', 'value')),
            new Filter('shelf', 'Shelf', static fn (Builder $query, string $value) => $query->where('shelf_id', $value), type: 'select', searchUrl: route('demo.shelves', absolute: false)),
            new Filter('trash', 'Is Trashed?', static function (): void {}, type: 'select', options: [1 => 'Yes', 0 => 'No'], default: '0'),
        ];
    }

    public bool $loading = false;

    protected function query(): Builder
    {
        Gate::authorize('viewAny', DemoBook::class);

        return match ($this->filters['trash'] ?? '0') {
            ''      => DemoBook::withTrashed(),
            '1'     => DemoBook::onlyTrashed(),
            default => DemoBook::withoutTrashed(),
        };
    }

    public function mount(?string $id = null, ?string $recordLabel = null): void
    {
        parent::mount($id ?? static::SCOPE . '-table', $recordLabel ?? 'books');
    }

    protected function bulkActionsView(): string
    {
        return static::VIEWS . '.bulk-actions';
    }

    /** @return array<int,Operation> */
    #[Computed]
    public function bulkOperations(): array
    {
        if ($this->selectedIds === []) {
            return [];
        }

        $rows = DemoBook::withTrashed()->whereKey($this->selectedIds)->get();
        if ($rows->count() !== count($this->selectedIds)) {
            return [];
        }

        return array_filter(
            [Operation::Delete, Operation::Restore, Operation::ForceDelete],
            static fn (Operation $operation): bool => $rows->every(
                static fn ($row): bool => ($operation === Operation::Delete ? !$row->trashed() : $row->trashed()) && Gate::allows($operation, $row)
            )
        );
    }

    #[Locked]
    public string $bulkMessage = '';

    public function submitBulk(string $operation): void
    {

        try {
            app(BulkAction::class)->handle($operation, $this->selectedIds);
        } catch (\Throwable $exception) {
            report($exception);
            $this->dispatch('dialog:show', id: $this->tableId . '-bulk-failure');

            return;
        }

        $this->dispatch('dialog:hide', id: $this->tableId . '-confirm-' . $operation);
        $this->bulkMessage = Operation::from($operation)->successMessage(count($this->selectedIds));
        $this->clearSelection();
        $this->dispatch('toast:show', id: $this->tableId . '-bulk-success');
    }

    public function delete(int|string $key): void
    {
        try {
            app(DeleteAction::class)->handle($key);
        } catch (\Throwable $exception) {
            report($exception);
            $this->dispatch('dialog:show', id: static::SCOPE . '-failure');

            return;
        }

        $this->dispatch('dialog:hide', id: static::SCOPE . '-delete-confirm-' . bin2hex((string) $key));
        $this->dispatch('toast:show', id: static::SCOPE . '-delete');
    }

    public function restore(int|string $key): void
    {
        try {
            app(RestoreAction::class)->handle($key);
        } catch (\Throwable $exception) {
            report($exception);
            $this->dispatch('dialog:show', id: static::SCOPE . '-failure');

            return;
        }

        $this->dispatch('dialog:hide', id: static::SCOPE . '-restore-confirm-' . bin2hex((string) $key));
        $this->dispatch('toast:show', id: static::SCOPE . '-restore');
    }

    public function forceDelete(int|string $key): void
    {
        try {
            app(ForceDeleteAction::class)->handle($key);
        } catch (\Throwable $exception) {
            report($exception);
            $this->dispatch('dialog:show', id: static::SCOPE . '-failure');

            return;
        }

        $this->dispatch('dialog:hide', id: static::SCOPE . '-forceDelete-confirm-' . bin2hex((string) $key));
        $this->dispatch('toast:show', id: static::SCOPE . '-forceDelete');
    }
}
