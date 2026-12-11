@forelse ($this->bulkOperations as $operation)
    <x-sirius::dropdown.item :data-sir-dialog-open="$tableId.'-confirm-'.$operation->value" :icon="$operation->icon()" :name="$operation->translatableLabel()" />
@empty
    @if ($selectedIds)
        <li role="status">{{ __('Select eligible items with the same deletion state.') }}</li>
    @endif
@endforelse

@teleport('body')
    <div>
        @foreach ($this->bulkOperations as $operation)
            <x-sirius::alert :id="$tableId.'-confirm-'.$operation->value" variant="warning" icon="heroicon-o-exclamation-triangle" :title="$operation->translatableLabel()" :text="$operation->confirmationMessage(count($selectedIds))">
                <x-slot:footer>
                    <x-sirius::button icon="heroicon-o-x-mark" data-sir-dialog-close>{{ __('sirius-crud.cancel') }}</x-sirius::button>
                    <x-sirius::button wire:click="submitBulk('{{ $operation->value }}')" :variant="$operation->buttonVariant()" wire:loading.class="sir-button--loading" wire:target="submitBulk" :icon="$operation->icon()">{{ __('sirius-crud.'.$operation->value) }}</x-sirius::button>
                </x-slot:footer>
            </x-sirius::alert>
        @endforeach
        @if ($this->bulkMessage)
            <x-sirius::toast :id="$tableId.'-bulk-success'" variant="success" :title="__('sirius-crud.success')" :text="$this->bulkMessage" />
        @endif
    </div>
@endteleport
