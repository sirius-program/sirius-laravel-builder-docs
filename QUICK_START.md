# Quick start

Build a book catalog from a Laravel application with a migrated Book model. In this example the books table has a primary key and a required title. Make title mass assignable in the model. Connect the application to a development database with its migrations applied.

## Install and check

Follow the [installation guide](SETUP.md) to install Sirius UI, load its assets in the Livewire layout and install Builder with Composer's development flag. For a local checkout next to your application, run:

~~~shell
composer config repositories.sirius-builder path ../sirius-laravel-builder
composer require sirius/ui
composer require --dev sirius/laravel-builder:@dev
php artisan make:crud --check
~~~

## Generate a resource

~~~shell
php artisan make:crud --model=Book --export=crud/book.json
~~~

Accept the model's table, include title as a text field, and review its Create and Update validation. Choose Pages for separate URLs or Dialogs for a single Index screen. Select write operations and review the proposed route names, policy, files and overwrite prompts before choosing Generate. Index and detail are always included.

## Open the catalog

Configure the generated policy for the intended actors. A newly scaffolded policy denies access initially. With the default protected routes, sign in as an authorized test user in your application and open the Index URL shown in the review. Submit a title, inspect its detail and edit it. See [actions and policies](ACTIONS.md).

Try the same interactions in the public [Pages demo](/demos/pages) and [Dialogs demo](/demos/dialogs). Both use the same private session library. The demo policy explicitly authorizes a guest for books belonging to that session. Choose **Is Trashed? → Yes** after deleting a book to restore or permanently delete it. **Reset demo library** restores the two initial titles for both layouts in your session.

## Test and customize

~~~shell
php vendor/bin/pest tests/Feature/Crud/BookTest.php
php artisan vendor:publish --tag=sirius-builder-stubs
php artisan make:crud --import=crud/book.json --dry-run --no-interaction
~~~

Adjust fixture relationships and permissions as described in [generated tests](GENERATED_TESTS.md). Customize a [published stub](STUBS.md) and review the generated diff before approving any overwrite. Deploy generated application files with their runtime dependencies. Builder runs as a development dependency.
