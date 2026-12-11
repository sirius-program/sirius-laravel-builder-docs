<?php

declare(strict_types=1);

use App\Actions\DemoBook\BulkAction;
use App\Actions\DemoBook\CreateAction;
use App\Actions\DemoBook\UpdateAction;
use App\Demo\Library;
use App\Http\Controllers\GuideController;
use App\Models\DemoBook;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

beforeEach(function (): void {
    $this->withCookie(config('session.cookie'), Str::random(40));
});

it('serves every public guide and only registered guide paths', function (): void {
    foreach (GuideController::GUIDES as $slug => [$title]) {
        $this->get(route('docs.guide', $slug))->assertOk()->assertSee($title);
    }
    $this->get('/docs/guides/private')->assertNotFound();
    $this->get('/docs/guides/quick-start')->assertSee('data-copy-code', false)->assertSee(route('docs.guide', 'testing'));
});

it('opens both demo layouts and seeds a session only once', function (): void {
    $this->get('/demos/pages')->assertOk()->assertSee('Field Notes');
    $this->get('/demos/dialogs')->assertOk()->assertSee('A Pocket Atlas');
    expect(DemoBook::count())->toBe(2);
    $this->getJson('/demos/shelves?q=fic')->assertExactJson(['options' => [['value' => '2', 'label' => 'Fiction']], 'hasMore' => false]);
    $this->getJson('/demos/shelves?values[]=3')->assertJsonPath('options.0.label', 'Travel');
    $this->getJson('/demos/shelves?values=bad')->assertUnprocessable();
});

it('denies access to another library even with a known key', function (): void {
    $this->get('/demos/pages')->assertOk();
    $foreign = app(CreateAction::class)->handle(['title' => 'First library only', 'publication' => 'draft', 'shelf_id' => 2]);
    $oldSession = session()->getId();
    session()->flush();
    $this->withCookie(config('session.cookie'), Str::random(40));
    $this->get('/demos/dialogs')->assertOk()->assertDontSee('First library only');
    expect(session()->getId())->not->toBe($oldSession);
    $this->get(route('demo.pages.show', $foreign))->assertNotFound();
    $this->get(route('demo.pages.edit', $foreign))->assertNotFound();
    expect(Gate::allows('view', $foreign))->toBeFalse()
        ->and(Gate::allows('update', $foreign))->toBeFalse()
        ->and(fn () => app(UpdateAction::class)->handle($foreign->getKey(), ['title' => 'Forged']))->toThrow(ModelNotFoundException::class);
    $local = DemoBook::firstOrFail();
    expect(fn () => app(BulkAction::class)->handle('delete', [$local->getKey(), $foreign->getKey()]))->toThrow(HttpException::class);
    expect($local->fresh()->trashed())->toBeFalse();
    $this->post('/demos/dialogs/reset')->assertRedirect(route('demo.dialogs.index'));
    $this->assertDatabaseHas('demo_books', ['id' => $foreign->getKey(), 'title' => 'First library only', 'deleted_at' => null]);
});

it('validates publication and shelf values before persisting and assigns ownership on the server', function (): void {
    $this->get('/demos/pages')->assertOk();
    try {
        app(CreateAction::class)->handle(['title' => '', 'publication' => 'invented', 'shelf_id' => 4]);
        $this->fail('Invalid book was accepted.');
    } catch (ValidationException $error) {
        expect($error->errors())->toHaveKeys(['title', 'publication', 'shelf_id']);
    }
    $book = app(CreateAction::class)->handle(['title' => 'Local', 'publication' => 'published', 'shelf_id' => 1, 'library' => 'foreign']);
    expect($book->library)->toBe(Library::key());
    $this->post('/demos/pages/reset')->assertRedirect(route('demo.pages.index'));
    $this->assertDatabaseMissing('demo_books', ['id' => $book->getKey()]);
});

it('requires a csrf token to reset a demo session', function (): void {
    $this->get('/demos/pages')->assertOk();
    app()->instance('env', 'local');
    $this->post('/demos/pages/reset')->assertStatus(419);
});
