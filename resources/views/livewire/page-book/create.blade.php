<div>
    <x-sirius::card id="pagebook-create">
        <x-slot:header>
            <h2 class="font-bold">{{ ucwords(__('sirius-crud.pages.create', ['resource' => __('page book')])) }}</h2>
        </x-slot:header>

        <form wire:submit="saveCreate" wire:key="pagebook-create-form" novalidate>
            <div class="grid gap-3">
                <x-sirius::input id="pagebook-title" wire:key="pagebook-title" wire:model.blur="form.title" error-key="form.title" :label="'Title'" required type="text"/>
                <x-sirius::select id="pagebook-publication" wire:key="pagebook-publication" wire:model.blur="form.publication" error-key="form.publication" :label="'Publication'" required :options="[['value' => 'draft', 'label' => __('Draft')], ['value' => 'published', 'label' => __('Published')]]"/>
                <x-sirius::select id="pagebook-shelf_id" wire:key="pagebook-shelf_id" wire:model.blur="form.shelf_id" error-key="form.shelf_id" :label="'Shelf'" required :search-url="'/demos/shelves'"/>
                <div class="mt-3 flex flex-row-reverse justify-between">
                    <x-sirius::button type="submit" icon="heroicon-o-paper-airplane" wire:loading.class="sir-button--loading" wire:target="saveCreate" variant="primary">
                        {{ __('sirius-crud.submit', ['resource' => __('page book')]) }}
                    </x-sirius::button>
                    <x-sirius::button wire:navigate as="a" :href="route('demo.pages.index')" class="inline-flex items-center gap-2"><x-sirius::icon name="heroicon-o-x-mark" /> {{ __('sirius-crud.cancel', ['resource' => __('page book')]) }}</x-sirius::button>
                </div>
            </div>
        </form>

        <x-sirius::alert id="pagebook-write-failure" variant="danger" :title="__('sirius-crud.failed', ['resource' => __('page book')])" :text="__('sirius-crud.failure_message', ['resource' => __('page book')])" :closable="true" />
    </x-sirius::card>
</div>
