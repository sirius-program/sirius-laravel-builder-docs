<div>
    <div x-data="{
        pending: null,
        async openDialog(button, id, load) {
            if (this.pending) return;
            this.pending = button;
            try { await load(); }
            catch { id += '-load-failure'; }
            this.pending = null;
            await $nextTick();
            if (!button.isConnected) return;
            button.focus({ preventScroll: true });
            $dispatch('dialog:show', { id });
        }
    }">
        @can('create', \App\Models\DemoBook::class)
            <x-sirius::button data-crud-create class="mb-3" size="md" icon="heroicon-o-plus" variant="primary"
                x-bind:class="{ 'sir-button--loading': pending === $el }"
                x-on:click="openDialog($el, 'dialogbook-form', () => $wire.openCreate())">{{ __('sirius-crud.create', ['resource' => __('dialog book')]) }}</x-sirius::button>
        @endcan

        <x-sirius::card id="dialogbook-index">
            <x-slot:header>
                <h2 class="font-bold">{{ ucwords(__('sirius-crud.pages.index', ['resource' => __('dialog book')])) }}</h2>
            </x-slot:header>

            <livewire:dialog-book.resource-table :loading="false" />

            <style>
                /* Trashed table rows */

                tr:has(> td > [data-crud-trashed]) > td:not(:last-child, :has(.sir-badge)) {
                    color: var(--sir-color-danger);
                }
            </style>

            <x-sirius::dialog id="dialogbook-read-detail" :header="ucwords(__('sirius-crud.details', ['resource' => __('dialog book')]))"
                x-on:dialog:close.self="if (!['replaced', 'api', 'navigation', 'removed'].includes($event.detail.reason)) $wire.closeDetail()">
                <x-slot:body>
                    @if ($detailKey !== null)
                        @if ($this->details)
                            <dl class="grid gap-3">
                                @foreach ($this->details as $field)
                                    <div class="grid gap-1 border-s-2 ps-3">
                                        <dt class="text-sm font-semibold opacity-75">{{ $field['label'] }}</dt>
                                        <dd class="wrap-anywhere whitespace-pre-line">{{ $field['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @else
                            <p>{{ __('sirius-crud.empty_fields') }}</p>
                        @endif
                    @endif
                </x-slot:body>
            </x-sirius::dialog>

            <x-sirius::dialog id="dialogbook-form"
                initial-focus="form :is(input:not([type=hidden]), select, textarea, button):not([disabled])"
                x-on:dialog:close.self="if (!['replaced', 'api', 'navigation', 'removed'].includes($event.detail.reason)) $wire.closeForm()">
                <x-slot:header>
                    {{ ucwords($formMode === 'update' ? __('sirius-crud.pages.edit', ['resource' => __('dialog book')]) : __('sirius-crud.pages.create', ['resource' => __('dialog book')])) }}
                </x-slot:header>
                <x-slot:body>
                    @if ($formMode === 'create')
                        <form wire:submit="saveCreate" wire:key="dialogbook-create-form-{{ $formCycle }}" novalidate>
                            <div class="grid gap-3">
                                <x-sirius::input id="dialogbook-title" wire:key="dialogbook-title" wire:model.blur="form.title" error-key="form.title" :label="'Title'" required type="text"/>
                                <x-sirius::select id="dialogbook-publication" wire:key="dialogbook-publication" wire:model.blur="form.publication" error-key="form.publication" :label="'Publication'" required :options="[['value' => 'draft', 'label' => __('Draft')], ['value' => 'published', 'label' => __('Published')]]"/>
                                <x-sirius::select id="dialogbook-shelf_id" wire:key="dialogbook-shelf_id" wire:model.blur="form.shelf_id" error-key="form.shelf_id" :label="'Shelf'" required :search-url="'/demos/shelves'"/>
                                <div class="mt-3 flex flex-row-reverse justify-between">
                                    <x-sirius::button type="submit" icon="heroicon-o-paper-airplane" wire:loading.class="sir-button--loading" wire:target="saveCreate" variant="primary">
                                        {{ __('sirius-crud.submit', ['resource' => __('dialog book')]) }}
                                    </x-sirius::button>
                                    <x-sirius::button type="button" icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel', ['resource' => __('dialog book')]) }}</x-sirius::button>
                                </div>
                            </div>
                        </form>
                    @endif
                    @if ($formMode === 'update')
                        <form wire:submit="saveUpdate" wire:key="dialogbook-update-form-{{ $formCycle }}" novalidate>
                            <div class="grid gap-3">
                                <x-sirius::input id="dialogbook-title" wire:key="dialogbook-title" wire:model.blur="form.title" error-key="form.title" :label="'Title'" required type="text"/>
                                <x-sirius::select id="dialogbook-publication" wire:key="dialogbook-publication" wire:model.blur="form.publication" error-key="form.publication" :label="'Publication'" required :options="[['value' => 'draft', 'label' => __('Draft')], ['value' => 'published', 'label' => __('Published')]]"/>
                                <x-sirius::select id="dialogbook-shelf_id" wire:key="dialogbook-shelf_id" wire:model.blur="form.shelf_id" error-key="form.shelf_id" :label="'Shelf'" required :search-url="'/demos/shelves'"/>
                                <div class="mt-3 flex flex-row-reverse justify-between">
                                    <x-sirius::button type="submit" icon="heroicon-o-paper-airplane" wire:loading.class="sir-button--loading" wire:target="saveUpdate" variant="primary">
                                        {{ __('sirius-crud.submit', ['resource' => __('dialog book')]) }}
                                    </x-sirius::button>
                                    <x-sirius::button type="button" icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel', ['resource' => __('dialog book')]) }}</x-sirius::button>
                                </div>
                            </div>
                        </form>
                    @endif
                </x-slot:body>
            </x-sirius::dialog>

            <x-sirius::alert id="dialogbook-read-detail-load-failure" variant="danger" :title="__('sirius-crud.failed')" :text="__('sirius-crud.dialog_load_failed')" :closable="true" />
            <x-sirius::alert id="dialogbook-table-bulk-failure" variant="danger" :title="__('sirius-crud.failed')" :text="__('The selection could not be changed.')" :closable="true" />
            <x-sirius::alert id="dialogbook-failure" variant="danger" :title="__('sirius-crud.failed', ['resource' => __('dialog book')])" :text="__('sirius-crud.failure_message', ['resource' => __('dialog book')])" :closable="true" />
            <x-sirius::alert id="dialogbook-form-load-failure" variant="danger" :title="__('sirius-crud.failed')" :text="__('sirius-crud.dialog_load_failed')" :closable="true" />
            <x-sirius::alert id="dialogbook-write-failure" variant="danger" :title="__('sirius-crud.failed', ['resource' => __('dialog book')])" :text="__('sirius-crud.failure_message', ['resource' => __('dialog book')])" :closable="true" x-on:dialog:close="if ($wire.formMode && $event.detail.reason !== 'replaced') $dispatch('dialog:show', { id: 'dialogbook-form' })" />

            <x-sirius::toast id="dialogbook-delete" variant="success" :title="__('sirius-crud.success', ['resource' => __('dialog book')])" :text="__('sirius-crud.completed.delete', ['resource' => __('dialog book')])" />
            <x-sirius::toast id="dialogbook-restore" variant="success" :title="__('sirius-crud.success', ['resource' => __('dialog book')])" :text="__('sirius-crud.completed.restore', ['resource' => __('dialog book')])" />
            <x-sirius::toast id="dialogbook-forceDelete" variant="success" :title="__('sirius-crud.success', ['resource' => __('dialog book')])" :text="__('sirius-crud.completed.forceDelete', ['resource' => __('dialog book')])" />
            <x-sirius::toast id="dialogbook-create" variant="success" :title="__('sirius-crud.success', ['resource' => __('dialog book')])" :text="__('sirius-crud.completed.create', ['resource' => __('dialog book')])" />
            <x-sirius::toast id="dialogbook-update" variant="success" :title="__('sirius-crud.success', ['resource' => __('dialog book')])" :text="__('sirius-crud.completed.update', ['resource' => __('dialog book')])" />
        </x-sirius::card>
    </div>
</div>
