<?php

declare(strict_types=1);

use App\Http\Controllers\DemoLibraryController;
use App\Http\Controllers\GuideController;
use App\Http\Middleware\OpenDemoLibrary;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::redirect('/docs', '/getting-started/introduction')->name('docs');

Route::view('/getting-started/introduction', 'docs.started.introduction')->name('started.introduction');
Route::view('/getting-started/installation', 'docs.started.installation')->name('started.installation');
Route::view('/getting-started/architecture', 'docs.started.architecture')->name('started.architecture');

Route::middleware(OpenDemoLibrary::class)->group(__DIR__ . '/demos.php');
Route::get('/demos/shelves', [DemoLibraryController::class, 'shelves'])->name('demo.shelves');
Route::post('/demos/{layout}/reset', [DemoLibraryController::class, 'reset'])
    ->whereIn('layout', ['pages', 'dialogs'])->middleware('throttle:30,1')->name('demo.reset');

Route::get('/docs/guides/{guide}', GuideController::class)
    ->whereIn('guide', array_keys(GuideController::GUIDES))->name('docs.guide');
