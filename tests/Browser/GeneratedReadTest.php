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
        $table->boolean('available')->nullable();
    });
    $db->table('browser_listings')->insert([['title' => 'Amber desk', 'available' => true], ['title' => 'Oak desk', 'available' => false]]);

    BrowserListing::deleting(static fn (BrowserListing $record): bool => $record->getKey() !== 1);
    BrowserListing::creating(static fn (BrowserListing $listing): ?bool => $listing->title === 'Rejected desk' ? false : null);

    $definition = new ModelDefinition(BrowserListing::class, 'BrowserListing', false);
    $identity = (new ResourceNamer)->identify($definition, 'browser_listings', 'Browser' . ucfirst($layout->value));
    $identity = new ResourceIdentity($identity->name, $identity->suggestedTable, $identity->livewireNamespace, $identity->actionNamespace, $identity->viewPath, $identity->viewName, $identity->testPath, new RouteDefinition($identity->routes->urlPrefix, $identity->routes->namePrefix, ['web']));
    $schema = app(SchemaInspector::class)->inspect(new BrowserListing);
    $planner = new FieldPlanner;
    $plans = [
        $planner->plan($schema, $schema->columns[1], FieldType::Text),
        $planner->plan($schema, $schema->columns[0], FieldType::Number),
        $planner->plan($schema, $schema->columns[2], FieldType::Boolean),
    ];
    $resource = new ResourceDefinition($definition, $identity, new OperationSelection(false, [Operation::Create, Operation::Update, Operation::Delete]), $layout, new PolicyDefinition(false), array_column($plans, 'field'), fieldPlans: $plans);

    $files = new Filesystem;
    $original = base_path();
    $originalLang = lang_path();
    $temporary = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'builder-read-' . bin2hex(random_bytes(12));

    try {
        $files->ensureDirectoryExists($temporary . '/routes');
        $files->put($temporary . '/routes/web.php', "<?php\n");
        $files->put($temporary . '/composer.json', json_encode(['require' => ['sirius/ui' => '0.1.2']], JSON_THROW_ON_ERROR));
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

        require $temporary . '/app/Validation/' . $identity->name . 'Validation.php';
        foreach ($files->files($temporary . '/app/Actions/' . $identity->name) as $file) {
            require $file->getPathname();
        }

        app('translator')->addPath($temporary . '/lang');
        View::getFinder()->prependLocation($temporary . '/resources/views');

        require $temporary . '/routes/web.php';
        Route::getRoutes()->refreshNameLookups();

        $toastPrefix = strtolower($identity->name);
        $page = visit($identity->routes->urlPrefix);
        $page->assertSeeIn('[data-table-row="1"] .sir-badge.sir-tone--success', 'Yes')
            ->assertSeeIn('[data-table-row="2"] .sir-badge.sir-tone--danger', 'No')
            ->assertScript("Math.round(document.querySelector('[data-sir-table] th:first-child').getBoundingClientRect().width)", 50)
            ->assertScript("Math.round(document.querySelector('[data-sir-table] th:last-child').getBoundingClientRect().width)", 160)
            ->assertScript("getComputedStyle(document.querySelector('[data-table-row] td:first-child')).textAlign", 'center')
            ->assertScript("getComputedStyle(document.querySelector('[data-table-row] td:last-child')).textAlign", 'center')
            ->assertScript("getComputedStyle(document.querySelector('[data-sir-table] th:nth-child(3)')).textAlign", 'right')
            ->assertScript("getComputedStyle(document.querySelector('[data-table-row] td:last-child .sir-table-actions')).justifyContent", 'center')
            ->assertScript("getComputedStyle(document.querySelector('[data-table-row] td:nth-child(3)')).textAlign", 'right');
        $holdRequest = static function (bool $fail = false) use ($page): void {
            $page->script('window.failDialogRequest = ' . ($fail ? 'true' : 'false'));
            $page->script(<<<'JS'
                () => {
                    const fetch = window.fetch;
                    const gate = new Promise(resolve => window.releaseDialogRequest = resolve);
                    window.dialogRequestHeld = false;
                    window.dialogRequests = 0;
                    window.fetch = async (...args) => {
                        if (String(args[0]?.url ?? args[0]).includes('/update')) {
                            window.dialogRequests++;
                            window.dialogRequestHeld = true;
                            await gate;
                            window.fetch = fetch;
                            if (window.failDialogRequest) throw new TypeError('Connection lost');
                        }
                        return fetch(...args);
                    };
                }
                JS);
        };
        $openDialog = static function (string $trigger, bool $fail = false) use ($page, $layout, $holdRequest): void {
            if ($layout === Layout::Pages) {
                $page->click($trigger);

                return;
            }

            $page->script("document.addEventListener('click', event => window.dialogTrigger = event.target.closest('button'), { capture: true, once: true })");
            $holdRequest($fail);
            $page->click($trigger)->assertVisible('button[aria-busy=true]:disabled:visible .sir-spinner')
                ->assertScript('window.dialogRequestHeld', true)->assertScript("window.dialogTrigger.matches('button[aria-busy=true]:disabled')", true)->assertMissing('dialog[open]');
            if ($trigger === 'Create') {
                $page->click('[data-table-row="1"] [aria-label="View"]')->assertMissing('dialog[open]')
                    ->assertScript('window.dialogRequests', 1)
                    ->assertScript("Array.from(document.querySelectorAll('button[aria-busy=true]')).filter(button => button.checkVisibility()).length", 1);
            }
            $page->script('window.releaseDialogRequest()');
        };
        if ($layout === Layout::Dialogs) {
            $openDialog('Create', true);
            $page->assertSeeIn('dialog[open]', 'Unable to load this dialog. Please try again.')
                ->click('dialog[open] [data-sir-dialog-close]')->assertMissing('dialog[open]');
        }
        $openDialog('Create');
        $input = 'form[wire\:submit] input[wire\:model\.blur="form.title"]';
        $submit = 'form[wire\:submit^="save"] button[type=submit]';
        if ($layout === Layout::Dialogs) {
            $page->assertVisible($input)->assertPresent($input . ':focus')->fill($input, 'Discard me')->keys($input, 'Escape')->assertMissing($input)
                ->assertPresent('[data-crud-create]:focus')->click('[data-crud-create]')->assertVisible('dialog[open]');
            $page->assertValue($input, '');
        }

        $cancel = $layout === Layout::Dialogs ? 'button[data-sir-dialog-close]' : 'a[wire\:navigate]';
        $page->assertSeeIn($submit, 'Submit')->assertVisible($submit . ' svg')->assertVisible('form[wire\:submit="saveCreate"] ' . $cancel . ' svg');
        $page->assertScript("(() => { const submit = document.querySelector('form[novalidate] button[type=submit]'); const cancel = submit.nextElementSibling; return submit.getBoundingClientRect().left > cancel.getBoundingClientRect().right; })()", true);
        $page->keys($submit, 'Tab')->assertPresent('form ' . $cancel . ':focus');
        $page->assertPresent($input . '[required]')->assertVisible('form label .sir-required');
        $holdRequest();
        $page->click($submit)->assertVisible('form button[aria-busy=true]:disabled .sir-spinner')->assertMissing($submit . ' svg:visible')->assertScript('window.dialogRequestHeld', true);
        $page->script('window.releaseDialogRequest()');
        if ($layout === Layout::Dialogs) {
            $page->script(<<<'JS'
                () => {
                    window.toastFades = [];
                    document.addEventListener('toast:open', event => {
                        const panel = document.getElementById(event.target.id + '-panel');
                        let previous = 0;
                        function sample() {
                            if (!panel.matches(':popover-open') || panel.dataset.closing) return;
                            const opacity = Number(getComputedStyle(panel).opacity);
                            if (opacity + 0.1 < previous) window.toastFades.push(panel.id);
                            previous = opacity;
                            requestAnimationFrame(sample);
                        }
                        requestAnimationFrame(sample);
                    });
                }
                JS);
        }
        $page->assertAttribute($input, 'aria-invalid', 'true')
            ->fill($input, 'Rejected desk')->click($submit)->assertSeeIn('dialog[open]', 'Operation failed')
            ->click('dialog[open] [data-sir-dialog-close]')->assertMissing('#' . $toastPrefix . '-write-failure[open]')->assertValue($input, 'Rejected desk')
            ->fill($input, 'Birch desk')->click($submit)->assertSee('Birch desk')
            ->assertVisible('#' . $toastPrefix . '-create-panel');
        $openDialog('[data-table-row="3"] [aria-label="Edit"]');
        $page->assertSeeIn($submit, 'Submit')->assertValue($input, 'Birch desk')->fill($input, 'Birch desk updated')->click($submit)->assertSeeIn('[data-table-row="3"]', 'Birch desk updated')->assertMissing('dialog[open]')
            ->assertVisible('#' . $toastPrefix . '-update-panel')
            ->assertSee('Amber desk')
            ->fill('input[type=search]', 'Oak')
            ->assertDontSee('Amber desk')
            ->assertSee('Oak desk');
        $openDialog('[aria-label="View"]');

        if ($layout === Layout::Pages) {
            $page->assertPathIs($identity->routes->urlPrefix . '/2')->assertSee('Oak desk')->assertMissing('[data-sir-table]')->assertVisible('.sir-card-header h2')->click('Back')->assertVisible('[data-sir-table]');
        } else {
            $page->assertVisible('dialog[open]')->assertSeeIn('dialog[open]', 'Oak desk')->click('dialog[open] [data-sir-dialog-close]')->assertMissing('dialog[open]');
            $toastSizes = "Array.from(document.querySelectorAll('#{$toastPrefix}-update-panel [data-sir-toast-copy] > *'), element => getComputedStyle(element).fontSize)";
            $page->script("window.originalToastSizes = JSON.stringify($toastSizes)");
            $page->assertScript("$toastSizes.length", 2);
            $page->click('[aria-label="Delete"]')->assertVisible('dialog[open]')
                ->assertVisible('dialog[open] #' . $toastPrefix . '-update-panel:popover-open')
                ->assertScript("getComputedStyle(document.querySelector('dialog[open] [data-sir-toast-copy]')).textAlign", 'start')
                ->assertScript("JSON.stringify($toastSizes) === window.originalToastSizes", true)
                ->assertScript('window.toastFades', [])->click('Cancel')->assertMissing('dialog[open]')->assertSee('Oak desk');
            $page->click('[aria-label="Delete"]');
            $holdRequest();
            $page->click('dialog[open] button[type=submit]')->assertVisible('dialog[open] button[aria-busy=true]:disabled .sir-spinner');
            $page->script('window.releaseDialogRequest()');
            $page->assertSee('Browser dialogs deleted.')->assertDontSee('Oak desk');
            $page->fill('input[type=search]', 'Amber')->click('[aria-label="Delete"]')->click('dialog[open] button[type=submit]')
                ->assertSeeIn('dialog[open]', 'Operation failed')->assertSee('Amber desk');
        }

        $page->assertNoJavaScriptErrors();
    } finally {
        $files->deleteDirectory($temporary);
    }
})->with([Layout::Pages, Layout::Dialogs]);
