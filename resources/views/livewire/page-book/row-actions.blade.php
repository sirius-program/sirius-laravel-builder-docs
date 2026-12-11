<div class="sir-table-actions" style="justify-content: center" @if ($record->trashed()) data-crud-trashed @endif>
    @can('view', $record)
        <x-sirius::tooltip :text="__('sirius-crud.view', ['resource' => __('page book')])"><x-sirius::button wire:navigate as="a" :href="route('demo.pages.show', $record)" variant="info" size="sm" icon="heroicon-o-eye" :aria-label="__('sirius-crud.view', ['resource' => __('page book')])" /></x-sirius::tooltip>
    @endcan

    @if (!$record->trashed())
    @can('update', $record)
        <x-sirius::tooltip :text="__('sirius-crud.edit', ['resource' => __('page book')])"><x-sirius::button wire:navigate as="a" :href="route('demo.pages.edit', $record)" variant="warning" size="sm" icon="heroicon-o-pencil" :aria-label="__('sirius-crud.edit', ['resource' => __('page book')])" /></x-sirius::tooltip>
    @endcan
    @endif

    @if (!$record->trashed())
    @can('delete', $record)
        <x-sirius::tooltip :text="__('sirius-crud.delete', ['resource' => __('page book')])"><x-sirius::button size="sm" variant="danger" icon="heroicon-o-trash" :aria-label="__('sirius-crud.delete', ['resource' => __('page book')])" data-sir-dialog-open="pagebook-delete-confirm-{{ bin2hex((string) $record->getKey()) }}" /></x-sirius::tooltip>
        <x-sirius::alert id="pagebook-delete-confirm-{{ bin2hex((string) $record->getKey()) }}" variant="warning" icon="heroicon-o-exclamation-triangle" :title="__('sirius-crud.confirm.delete', ['resource' => __('page book')])" :text="__('sirius-crud.warning.delete', ['resource' => __('page book')])">
            <x-slot:footer>
                <x-sirius::button icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel', ['resource' => __('page book')]) }}</x-sirius::button>
                <form wire:submit="delete({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                    <x-sirius::button type="submit" variant="danger" icon="heroicon-o-trash" wire:loading.class="sir-button--loading" wire:target="delete({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                        {{ __('sirius-crud.delete', ['resource' => __('page book')]) }}
                    </x-sirius::button>
                </form>
            </x-slot:footer>
        </x-sirius::alert>
    @endcan
    @endif

    @if ($record->trashed())
    @can('restore', $record)
        <x-sirius::tooltip :text="__('sirius-crud.restore', ['resource' => __('page book')])"><x-sirius::button size="sm" variant="success" icon="heroicon-o-arrow-uturn-left" :aria-label="__('sirius-crud.restore', ['resource' => __('page book')])" data-sir-dialog-open="pagebook-restore-confirm-{{ bin2hex((string) $record->getKey()) }}" /></x-sirius::tooltip>
        <x-sirius::alert id="pagebook-restore-confirm-{{ bin2hex((string) $record->getKey()) }}" variant="warning" icon="heroicon-o-exclamation-triangle" :title="__('sirius-crud.confirm.restore', ['resource' => __('page book')])" :text="__('sirius-crud.warning.restore', ['resource' => __('page book')])">
            <x-slot:footer>
                <x-sirius::button icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel', ['resource' => __('page book')]) }}</x-sirius::button>
                <form wire:submit="restore({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                    <x-sirius::button type="submit" variant="success" icon="heroicon-o-arrow-uturn-left" wire:loading.class="sir-button--loading" wire:target="restore({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                        {{ __('sirius-crud.restore', ['resource' => __('page book')]) }}
                    </x-sirius::button>
                </form>
            </x-slot:footer>
        </x-sirius::alert>
    @endcan
    @endif

    @if ($record->trashed())
    @can('forceDelete', $record)
        <x-sirius::tooltip :text="__('sirius-crud.forceDelete', ['resource' => __('page book')])"><x-sirius::button size="sm" variant="danger" icon="heroicon-o-x-circle" :aria-label="__('sirius-crud.forceDelete', ['resource' => __('page book')])" data-sir-dialog-open="pagebook-forceDelete-confirm-{{ bin2hex((string) $record->getKey()) }}" /></x-sirius::tooltip>
        <x-sirius::alert id="pagebook-forceDelete-confirm-{{ bin2hex((string) $record->getKey()) }}" variant="warning" icon="heroicon-o-exclamation-triangle" :title="__('sirius-crud.confirm.forceDelete', ['resource' => __('page book')])" :text="__('sirius-crud.warning.forceDelete', ['resource' => __('page book')])">
            <x-slot:footer>
                <x-sirius::button icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel', ['resource' => __('page book')]) }}</x-sirius::button>
                <form wire:submit="forceDelete({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                    <x-sirius::button type="submit" variant="danger" icon="heroicon-o-x-circle" wire:loading.class="sir-button--loading" wire:target="forceDelete({{ \Illuminate\Support\Js::from($record->getKey()) }})">
                        {{ __('sirius-crud.forceDelete', ['resource' => __('page book')]) }}
                    </x-sirius::button>
                </form>
            </x-slot:footer>
        </x-sirius::alert>
    @endcan
    @endif

</div>