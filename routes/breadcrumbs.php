<?php

declare(strict_types=1);

use App\Http\Controllers\GuideController;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

Breadcrumbs::for('home', function (BreadcrumbTrail $trail): void {
    $trail->push('Home', route('home'));
});

Breadcrumbs::for('started', function (BreadcrumbTrail $trail): void {
    $trail->parent('home');
    $trail->push('Getting Started');
});

Breadcrumbs::for('started.introduction', function (BreadcrumbTrail $trail): void {
    $trail->parent('started');
    $trail->push('Introduction', route('started.introduction'));
});

Breadcrumbs::for('started.installation', function (BreadcrumbTrail $trail): void {
    $trail->parent('started');
    $trail->push('Installation', route('started.installation'));
});

Breadcrumbs::for('started.architecture', function (BreadcrumbTrail $trail): void {
    $trail->parent('started');
    $trail->push('Architecture', route('started.architecture'));
});

Breadcrumbs::for('docs.guide', function (BreadcrumbTrail $trail, string $guide): void {
    $trail->parent('home');
    $trail->push(GuideController::GUIDES[$guide][0], route('docs.guide', $guide));
});

foreach (['pages' => 'Pages demo', 'dialogs' => 'Dialogs demo'] as $layout => $label) {
    Breadcrumbs::for('demo.' . $layout . '.index', function (BreadcrumbTrail $trail) use ($layout, $label): void {
        $trail->parent('home');
        $trail->push($label, route('demo.' . $layout . '.index'));
    });
}
foreach (['create' => 'Create book', 'show' => 'Book details', 'edit' => 'Edit book'] as $page => $label) {
    Breadcrumbs::for('demo.pages.' . $page, function (BreadcrumbTrail $trail) use ($label): void {
        $trail->parent('demo.pages.index');
        $trail->push($label);
    });
}
