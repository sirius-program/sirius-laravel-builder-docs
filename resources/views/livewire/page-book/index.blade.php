<div>
    @can('create', \App\Models\DemoBook::class)
        <x-sirius::button wire:navigate as="a" :href="route('demo.pages.create')" size="md" variant="primary" class="mb-3 inline-flex items-center gap-2"><x-sirius::icon name="heroicon-o-plus" /> {{ __('sirius-crud.create', ['resource' => __('page book')]) }}</x-sirius::button>
    @endcan

    <x-sirius::card id="pagebook-index">
        <x-slot:header>
            <h2 class="font-bold">{{ ucwords(__('sirius-crud.pages.index', ['resource' => __('page book')])) }}</h2>
        </x-slot:header>

        <livewire:page-book.resource-table :loading="false" />

        <style>
            /* Trashed table rows */

            tr:has(> td > [data-crud-trashed]) > td:not(:last-child, :has(.sir-badge)) {
                color: var(--sir-color-danger);
            }
        </style>

        <x-sirius::alert id="pagebook-table-bulk-failure" variant="danger" :title="__('sirius-crud.failed')" :text="__('The selection could not be changed.')" :closable="true" />
        <x-sirius::alert id="pagebook-failure" variant="danger" :title="__('sirius-crud.failed', ['resource' => __('page book')])" :text="__('sirius-crud.failure_message', ['resource' => __('page book')])" :closable="true" />

        <x-sirius::toast id="pagebook-delete" variant="success" :title="__('sirius-crud.success', ['resource' => __('page book')])" :text="__('sirius-crud.completed.delete', ['resource' => __('page book')])" />
        <x-sirius::toast id="pagebook-restore" variant="success" :title="__('sirius-crud.success', ['resource' => __('page book')])" :text="__('sirius-crud.completed.restore', ['resource' => __('page book')])" />
        <x-sirius::toast id="pagebook-forceDelete" variant="success" :title="__('sirius-crud.success', ['resource' => __('page book')])" :text="__('sirius-crud.completed.forceDelete', ['resource' => __('page book')])" />
        <x-sirius::toast id="pagebook-create" variant="success" :title="__('sirius-crud.success', ['resource' => __('page book')])" :text="__('sirius-crud.completed.create', ['resource' => __('page book')])" :open="session('pagebook-saved') === 'create'" />
        <x-sirius::toast id="pagebook-update" variant="success" :title="__('sirius-crud.success', ['resource' => __('page book')])" :text="__('sirius-crud.completed.update', ['resource' => __('page book')])" :open="session('pagebook-saved') === 'update'" />
    </x-sirius::card>
</div>
