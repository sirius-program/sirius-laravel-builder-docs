<div class="sir-table-actions" style="justify-content: center" @if ($record->trashed()) data-crud-trashed @endif>
    @can('view', $record)
    <x-sirius::tooltip :text="__('sirius-crud.view', ['resource' => __('dialog book')])">
        <x-sirius::button :aria-label="__('sirius-crud.view', ['resource' => __('dialog book')])"  size="sm" icon="heroicon-o-eye" variant="info"
            x-bind:class="{ 'sir-button--loading': pending === $el }"
            x-on:click="openDialog($el, 'dialogbook-read-detail', () => $wire.$parent.showDetail({{ \Illuminate\Support\Js::from($record->getKey()) }}))"></x-sirius::button>
    </x-sirius::tooltip>
    @endcan

    @if (!$record->trashed())
    @can('update', $record)
    <x-sirius::tooltip :text="__('sirius-crud.edit', ['resource' => __('dialog book')])">
        <x-sirius::button :aria-label="__('sirius-crud.edit', ['resource' => __('dialog book')])"  size="sm" icon="heroicon-o-pencil" variant="warning"
            x-bind:class="{ 'sir-button--loading': pending === $el }"
            x-on:click="openDialog($el, 'dialogbook-form', () => $wire.$parent.openUpdate({{ \Illuminate\Support\Js::from($record->getKey()) }}))"></x-sirius::button>
    </x-sirius::tooltip>
    @endcan
    @endif

    @if (!$record->trashed())
    @can('delete', $record)
        <x-sirius::tooltip :text="__('sirius-crud.delete', ['resource' => __('dialog book')])"><x-sirius::button size="sm" variant="danger" icon="heroicon-o-trash" :aria-label="__('sirius-crud.delete', ['resource' => __('dialog book')])" data-sir-dialog-open="dialogbook-delete-confirm-{{ bin2hex((string) $record->getKey()) }}" /></x-sirius::tooltip>
        <x-sirius::alert id="dialogbook-delete-confirm-{{ bin2hex((string) $record->getKey()) }}" variant="warning" icon="heroicon-o-exclamation-triangle" :title="__('sirius-crud.confirm.delete', ['resource' => __('dialog book')])" :text="__('sirius-crud.warning.delete', ['resource' => __('dialog book')])">
            <x-slot:footer>
                <x-sirius::button icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel', ['resource' => __('dialog book')]) }}</x-sirius::button>
                <form wire:submit="delete({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                    <x-sirius::button type="submit" variant="danger" icon="heroicon-o-trash" wire:loading.class="sir-button--loading" wire:target="delete({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                        {{ __('sirius-crud.delete', ['resource' => __('dialog book')]) }}
                    </x-sirius::button>
                </form>
            </x-slot:footer>
        </x-sirius::alert>
    @endcan
    @endif

    @if ($record->trashed())
    @can('restore', $record)
        <x-sirius::tooltip :text="__('sirius-crud.restore', ['resource' => __('dialog book')])"><x-sirius::button size="sm" variant="success" icon="heroicon-o-arrow-uturn-left" :aria-label="__('sirius-crud.restore', ['resource' => __('dialog book')])" data-sir-dialog-open="dialogbook-restore-confirm-{{ bin2hex((string) $record->getKey()) }}" /></x-sirius::tooltip>
        <x-sirius::alert id="dialogbook-restore-confirm-{{ bin2hex((string) $record->getKey()) }}" variant="warning" icon="heroicon-o-exclamation-triangle" :title="__('sirius-crud.confirm.restore', ['resource' => __('dialog book')])" :text="__('sirius-crud.warning.restore', ['resource' => __('dialog book')])">
            <x-slot:footer>
                <x-sirius::button icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel', ['resource' => __('dialog book')]) }}</x-sirius::button>
                <form wire:submit="restore({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                    <x-sirius::button type="submit" variant="success" icon="heroicon-o-arrow-uturn-left" wire:loading.class="sir-button--loading" wire:target="restore({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                        {{ __('sirius-crud.restore', ['resource' => __('dialog book')]) }}
                    </x-sirius::button>
                </form>
            </x-slot:footer>
        </x-sirius::alert>
    @endcan
    @endif

    @if ($record->trashed())
    @can('forceDelete', $record)
        <x-sirius::tooltip :text="__('sirius-crud.forceDelete', ['resource' => __('dialog book')])"><x-sirius::button size="sm" variant="danger" icon="heroicon-o-x-circle" :aria-label="__('sirius-crud.forceDelete', ['resource' => __('dialog book')])" data-sir-dialog-open="dialogbook-forceDelete-confirm-{{ bin2hex((string) $record->getKey()) }}" /></x-sirius::tooltip>
        <x-sirius::alert id="dialogbook-forceDelete-confirm-{{ bin2hex((string) $record->getKey()) }}" variant="warning" icon="heroicon-o-exclamation-triangle" :title="__('sirius-crud.confirm.forceDelete', ['resource' => __('dialog book')])" :text="__('sirius-crud.warning.forceDelete', ['resource' => __('dialog book')])">
            <x-slot:footer>
                <x-sirius::button icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel', ['resource' => __('dialog book')]) }}</x-sirius::button>
                <form wire:submit="forceDelete({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                    <x-sirius::button type="submit" variant="danger" icon="heroicon-o-x-circle" wire:loading.class="sir-button--loading" wire:target="forceDelete({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                        {{ __('sirius-crud.forceDelete', ['resource' => __('dialog book')]) }}
                    </x-sirius::button>
                </form>
            </x-slot:footer>
        </x-sirius::alert>
    @endcan
    @endif

</div>