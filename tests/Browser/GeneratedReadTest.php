<?php

declare(strict_types=1);

use App\Traits\DisplaysFields;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Sirius\LaravelBuilder\Definitions\FieldType;
use Sirius\LaravelBuilder\Definitions\Layout;
use Sirius\LaravelBuilder\Definitions\ModelDefinition;
use Sirius\LaravelBuilder\Definitions\Operation;
use Sirius\LaravelBuilder\Definitions\OperationSelection;
use Sirius\LaravelBuilder\Definitions\PolicyDefinition;
use Sirius\LaravelBuilder\Definitions\ResourceDefinition;
use Sirius\LaravelBuilder\Definitions\ResourceIdentity;
use Sirius\LaravelBuilder\Definitions\RouteDefinition;
use Sirius\LaravelBuilder\Generators\ArtifactWriter;
use Sirius\LaravelBuilder\Generators\ResourceArtifacts;
use Sirius\LaravelBuilder\Inference\FieldPlanner;
use Sirius\LaravelBuilder\Schema\SchemaInspector;
use Sirius\LaravelBuilder\Support\ResourceNamer;
use Tests\Fixtures\BrowserListing;

it('searches the generated index and opens the selected record', function (Layout $layout): void {
    Vite::useHotFile(__DIR__ . '/.unused-vite-hot');
    config()->set('database.connections.generated_read_browser', ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']);
    config()->set('livewire.component_layout', 'components.docs-layout');

    $db = DB::connection('generated_read_browser');
    $db->getSchemaBuilder()->create('browser_listings', static function (Blueprint $table): void {
        $table->id();
        $table->string('title');
    });
    $db->table('browser_listings')->insert([['title' => 'Amber desk'], ['title' => 'Oak desk']]);

    BrowserListing::deleting(static fn (BrowserListing $record): bool => $record->getKey() !== 1);

    $definition = new ModelDefinition(BrowserListing::class, 'BrowserListing', false);
    $identity = (new ResourceNamer)->identify($definition, 'browser_listings', 'Browser' . ucfirst($layout->value));
    $identity = new ResourceIdentity($identity->name, $identity->suggestedTable, $identity->livewireNamespace, $identity->actionNamespace, $identity->viewPath, $identity->viewName, $identity->testPath, new RouteDefinition($identity->routes->urlPrefix, $identity->routes->namePrefix, ['web']));
    $schema = app(SchemaInspector::class)->inspect(new BrowserListing);
    $plan = (new FieldPlanner)->plan($schema, $schema->columns[1], FieldType::Text);
    $resource = new ResourceDefinition($definition, $identity, new OperationSelection(false, $layout === Layout::Dialogs ? [Operation::Delete] : []), $layout, new PolicyDefinition(false), [$plan->field], fieldPlans: [$plan]);

    $files = new Filesystem;
    $original = base_path();
    $originalLang = lang_path();
    $temporary = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'builder-read-' . bin2hex(random_bytes(12));

    try {
        $files->ensureDirectoryExists($temporary . '/routes');
        $files->put($temporary . '/routes/web.php', "<?php\n");
        $files->put($temporary . '/composer.json', json_encode(['require' => ['sirius/ui' => '0.1.0']], JSON_THROW_ON_ERROR));
        app()->setBasePath($temporary);
        app()->useLangPath($temporary . '/lang');

        try {
            (new ArtifactWriter)->apply((new ResourceArtifacts)->plan($resource, 'id', false, false));
        } finally {
            app()->setBasePath($original);
            app()->useLangPath($originalLang);
        }

        if (!trait_exists(DisplaysFields::class)) {
            require $temporary . '/app/Traits/DisplaysFields.php';
        }

        foreach ($files->files($temporary . '/app/Livewire/' . $identity->name) as $file) {
            require $file->getPathname();
        }

        if ($layout === Layout::Dialogs) {
            require $temporary . '/app/Actions/' . $identity->name . '/DeleteAction.php';
        }

        app('translator')->addPath($temporary . '/lang');
        View::getFinder()->prependLocation($temporary . '/resources/views');

        require $temporary . '/routes/web.php';
        Route::getRoutes()->refreshNameLookups();

        $page = visit($identity->routes->urlPrefix)
            ->assertSee('Amber desk')
            ->fill('input[type=search]', 'Oak')
            ->assertDontSee('Amber desk')
            ->assertSee('Oak desk')
            ->click('[aria-label="View"]');

        if ($layout === Layout::Pages) {
            $page->assertPathIs($identity->routes->urlPrefix . '/2')->assertSee('Oak desk')->assertMissing('[data-sir-table]');
        } else {
            $page->assertVisible('dialog[open]')->assertSeeIn('dialog[open]', 'Oak desk')->click('dialog[open] [data-sir-dialog-close]')->assertMissing('dialog[open]');
            $page->click('[aria-label="Delete"]')->assertVisible('dialog[open]')->click('Cancel')->assertMissing('dialog[open]')->assertSee('Oak desk');
            $page->click('[aria-label="Delete"]')->click('dialog[open] [wire\\:click]')->assertSee('Browser dialogs deleted.')->assertDontSee('Oak desk');
            $page->fill('input[type=search]', 'Amber')->click('[aria-label="Delete"]')->click('dialog[open] [wire\\:click]')
                ->assertSeeIn('dialog[open]', 'Operation failed')->assertSee('Amber desk');
        }

        $page->assertNoJavaScriptErrors();
    } finally {
        $files->deleteDirectory($temporary);
    }
})->with([Layout::Pages, Layout::Dialogs]);
