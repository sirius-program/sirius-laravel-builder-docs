<?php

declare(strict_types=1);

use App\Livewire\PageBook\CreatePage;
use App\Livewire\PageBook\EditPage;
use App\Livewire\PageBook\IndexPage;
use App\Livewire\PageBook\ShowPage;
use Illuminate\Support\Facades\Route;

Route::prefix('/demos/pages')->name('demo.pages.')->group(static function (): void {
    Route::get('/', IndexPage::class)->name('index');
    Route::get('/create', CreatePage::class)->name('create');
    Route::get('/{pageBook:id}', ShowPage::class)->name('show')->withTrashed();
    Route::get('/{pageBook:id}/edit', EditPage::class)->name('edit');
});

Route::get('/demos/dialogs', App\Livewire\DialogBook\IndexPage::class)->name('demo.dialogs.index');
