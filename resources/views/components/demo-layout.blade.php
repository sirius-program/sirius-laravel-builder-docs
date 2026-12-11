@php($mode = request()->routeIs('demo.pages.*') ? 'pages' : 'dialogs')
<x-docs-layout :title="ucfirst($mode).' demo'" :section="'demo.'.$mode">
    <x-header section="Live demos" :title="ucfirst($mode).' demo'" lead="A private library of sample books for this browser session." />
    <div class="mb-6 flex flex-wrap items-center gap-3">
        <x-sirius::link :href="route('demo.'.($mode === 'pages' ? 'dialogs' : 'pages').'.index')" wire:navigate>Try the {{ $mode === 'pages' ? 'Dialogs' : 'Pages' }} layout</x-sirius::link>
        <x-sirius::button data-sir-dialog-open="reset-library" variant="outline" size="sm">Reset demo library</x-sirius::button>
    </div>
    <x-sirius::alert id="reset-library" title="Reset your demo library?" text="Replace all your books in both layouts with the two sample books." variant="warning">
        <x-slot:footer>
            <x-sirius::button data-sir-dialog-close>Cancel</x-sirius::button>
            <form method="POST" action="{{ route('demo.reset', $mode) }}">
                @csrf
                <x-sirius::button type="submit" variant="danger">Reset library</x-sirius::button>
            </form>
        </x-slot:footer>
    </x-sirius::alert>
    @if(session('demo-reset'))
        <x-sirius::message variant="success">Your demo library has been reset.</x-sirius::message>
    @endif
    {{ $slot }}
</x-docs-layout>
