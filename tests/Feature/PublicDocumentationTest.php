<?php

declare(strict_types=1);

test('documentation pages are public and render Sirius UI', function (string $path, string $lead): void {
    $this->get($path)
        ->assertOk()
        ->assertSee($lead);
})->with([
    ['/', 'Your models.'],
    ['/getting-started/introduction', 'Get to know the core concepts behind Sirius Builder.'],
    ['/getting-started/installation', 'A ready foundation for you to build you own Laravel app.'],
    ['/getting-started/architecture', 'Clear responsibilities in every layer.'],
]);

test('the homepage links to the quick start and both working demos', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('make:crud --check')
        ->assertSee('Generate Livewire scaffolds')
        ->assertSee(route('docs.guide', 'quick-start'))->assertSee(route('demo.pages.index'))->assertSee(route('demo.dialogs.index'));
});
