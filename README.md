# Sirius Builder for Laravel Documentation

- [Install Builder for development and deploy generated CRUD](SETUP.md#production-installation)
- [Translate generated screens and resource names](LISTING.md#translate-generated-screens)
- [Use Create and Edit pages or Index dialogs](ACTIONS.md#create-and-edit-forms)
- [Customize shared table traits and enums](LISTING.md#shared-table-defaults)
- [Browse generated lists, filter rows and apply bulk actions](LISTING.md)
- [Call generated actions and customize Livewire validation, messages and policies](ACTIONS.md)
- [Save CRUD configurations and replay them in CI](WIZARD.md#saved-configurations-and-ci)
- [Run generated Pest suites and customize test fixtures](GENERATED_TESTS.md)
- [Generate files, resolve conflicts, and recover](GENERATION.md)
- [Publish and customize generation stubs](STUBS.md)
- [CSS formatting rules](CSS_STYLE.md)
- [Implementation plan and phase checklist](IMPLEMENTATION_PLAN.md)
- [Setup, configuration, Sirius UI, and public documentation](SETUP.md)
- [Resource definitions, model/enum discovery, and naming](DISCOVERY.md)
- [Field configuration, validation, and canonical values](FIELD_CONFIGURATION.md)
- [Database inspection and real-engine tests](DATABASE_INSPECTION.md)
- [Architecture and Phase 0 testing foundation](ARCHITECTURE.md)

## Try the package

Start with the [quick start](QUICK_START.md) to generate a resource. The [troubleshooting guide](TROUBLESHOOTING.md) covers common setup and generation issues.

Run `php artisan migrate` in the docs application, then visit `/demos/pages` or `/demos/dialogs`. Both layouts use the same synthetic book library within your anonymous browser session. Try changing a publication status, selecting a shelf, deleting a book, and restoring it with the **Is Trashed?** filter. **Reset demo library** restores the two samples for your session. The guest policy belongs to this demonstration. Generated applications use authenticated routes and a deny-by-default policy until you implement your own authorization.

## Documentation application development

Console messages now use Laravel's Termwind-backed components. The [interactive wizard](WIZARD.md) uses Laravel Prompts with Laravel's built-in native Windows fallback; see [console messages and Windows support](SETUP.md#console-messages-and-windows-support). CI includes a native Windows SQLite full-gate job alongside the Linux database matrix.

Use the existing Laravel application setup and installed dependency requirements. The current local application runs on PHP 8.5; its Pest 5 development stack requires PHP 8.4 or later. This is separate from the package's PHP 8.3 runtime target.

```shell
composer install
npm ci
npm run build
composer test
npx playwright install chromium
composer test:browser
```

`composer test` clears the configuration cache, checks formatting, runs static analysis and Rector checks, and executes non-browser tests. `composer test:browser` separately checks navigation, themes, and responsive behavior using built assets. After every implementation phase, update the relevant documentation and README files and run the required gates in every changed project.
