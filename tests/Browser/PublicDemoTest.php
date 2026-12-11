<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Vite;

uses(RefreshDatabase::class);

it('runs the complete anonymous book workflow', function (string $mode): void {
    Vite::useHotFile(__DIR__ . '/.unused-vite-hot');
    $scope = $mode === 'pages' ? 'pagebook' : 'dialogbook';
    $page = visit('/demos/' . $mode)->resize(1280, 900);
    $page->assertSee('Field Notes')->click('Create')->assertVisible('#' . $scope . '-title')
        ->click('Submit')->assertAttribute('#' . $scope . '-title', 'aria-invalid', 'true')
        ->fill('#' . $scope . '-title', 'Browser journal');
    foreach (['publication' => 'draft', 'shelf_id' => '2'] as $field => $value) {
        $page->click('#' . $scope . '-' . $field . '-search')->click('.ts-dropdown:visible [data-value="' . $value . '"]');
    }
    $page->click('Submit')->assertVisible('#' . $scope . '-create-panel:popover-open')->assertSee('Browser journal')
        ->click('[data-table-row]:has-text("Browser journal") [aria-label="View"]')->assertSee('Fiction');
    if ($mode === 'pages') {
        $page->click('Back');
    } else {
        $page->click('dialog[open] [data-sir-dialog-close]');
    }
    $page
        ->click('[data-table-row]:has-text("Browser journal") [aria-label="Edit"]')->assertValue('#' . $scope . '-title', 'Browser journal')
        ->fill('#' . $scope . '-title', 'Updated journal')->click('Submit')->assertVisible('#' . $scope . '-update-panel')
        ->assertVisible('[data-table-row]:has-text("Updated journal")')
        ->click('[data-table-row]:has-text("Updated journal") [aria-label="Delete"]')->click('dialog[open] button[type=submit]')->assertMissing('[data-table-row]:has-text("Updated journal")');
    $trash = static function (string $value) use ($page): void {
        $page->script("Livewire.find(document.querySelector('[data-sir-table]').getAttribute('wire:id')).\$set('filters.trash', " . json_encode($value) . ')');
    };
    $trash('1');
    $page->assertVisible('[data-table-row]:has-text("Updated journal")')->click('[data-table-row]:has-text("Updated journal") [aria-label="Restore"]')->click('dialog[open] button[type=submit]')->assertMissing('[data-table-row]:has-text("Updated journal")');
    $trash('0');
    $page->assertVisible('[data-table-row]:has-text("Updated journal")')->click('[data-table-row]:has-text("Updated journal") [aria-label="Delete"]')->click('dialog[open] button[type=submit]')->assertMissing('[data-table-row]:has-text("Updated journal")');
    $trash('1');
    $page->assertVisible('[data-table-row]:has-text("Updated journal")')->click('[data-table-row]:has-text("Updated journal") [aria-label="Permanently delete"]')->click('dialog[open] button[type=submit]')->assertMissing('[data-table-row]:has-text("Updated journal")')
        ->click('Reset demo library')->click('dialog[open] button[type=submit]')->assertSee('Your demo library has been reset.')->assertSee('Field Notes')
        ->resize(390, 844)->click('[data-theme-toggle]')->assertNoJavaScriptErrors();
    expect($page->script('document.documentElement.scrollWidth <= window.innerWidth'))->toBeTrue();
})->with(['pages', 'dialogs']);
