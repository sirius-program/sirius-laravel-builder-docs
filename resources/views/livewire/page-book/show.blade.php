<div>
    <x-sirius::card id="pagebook-show">
        <x-slot:header>
            <h2 class="font-bold">{{ ucwords(__('sirius-crud.pages.show', ['resource' => __('page book')])) }}</h2>
        </x-slot:header>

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

        <x-sirius::button wire:navigate as="a" :href="route('demo.pages.index')" icon="heroicon-o-arrow-left" class="mt-3">{{ __('sirius-crud.back', ['resource' => __('page book')]) }}</x-sirius::button>
    </x-sirius::card>
</div>
