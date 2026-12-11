# Test a generated CRUD resource

Choosing **Generate** writes a Pest feature suite for the selected operations. Choose **Include browser tests** to add a browser suite. Both suites use the test namespace configured in `sirius-builder.tests.namespace`. A nested resource such as `Catalog\Product` gets a matching subdirectory.

~~~shell
php vendor/bin/pest tests/Feature/Crud/Catalog/ProductTest.php
php vendor/bin/pest tests/Browser/Crud/Catalog/ProductTest.php
~~~

## Prepare the test application

Bind the application's Laravel test case to the relevant directories in `tests/Pest.php`. Configure a disposable database for each connection used by the model, migrate it, and load the normal generated routes and Livewire layout. Each generated example opens a transaction on the model's connection and restores its original transaction level during teardown. Configure isolation for any additional connections written by your factories or model observers.

For browser tests, install a version of `pestphp/pest-plugin-browser` compatible with the application's PHP and Pest versions. Install Playwright and Chromium, build the application's assets and load Livewire and Sirius UI in the layout. The generation review reports missing Pest setup and browser dependencies. Install these development tools in the consuming application when you want to run the corresponding suite.

## Customize the fixtures

Each suite defines two closures in `beforeEach`.

- **crudInput** returns sample form input for the selected fields. Replace example IDs with permitted related models, supply real endpoint option values and adapt sample strings or numbers to your validation rules. A password and its confirmation must match.
- **crudFixture** uses the model's factory when available. Its fallback creates an isolated model from sample attributes. Supply required omitted columns, relationships, tenant context and custom cast values here. Existing factories can provide states for these scenarios. Create tests still exercise the real generated action with the submitted fields, so omitted required values need a working application default or hook.

Authenticated tests use a test actor. Replace it with an application user when middleware requires membership, verification or a specific guard. Policy-enabled suites grant permissions for the subject model in positive examples and exercise denial separately. When the wizard scaffolds a policy, an additional example verifies its initial deny-by-default behavior. Adapt that example when implementing the real policy.

## What the suites verify

Feature tests open Index and detail, submit Livewire forms and execute each selected action. They check persisted values, validation error keys and applicable uniqueness rules. Password cases check hashing, confirmation and preservation on a blank update. Update tests also cover locked edit keys and stale models. Soft-delete and bulk examples assert the state of the selected rows after each operation.

Browser tests use the chosen layout to open details, submit forms, inspect feedback and confirm row or bulk operations. Where a text filter exists, they apply it and clear it. Complex widgets use canonical values through the Livewire form binding. Add widget-specific interactions and tenant-specific authorization scenarios where your application requires them.

## Package acceptance tests

Run `composer test:generated` in Builder to generate and execute the feature suites in a disposable Laravel application. Run `composer test:generated-browser` with the PHP version and browser tooling used by the sibling docs project. The generated suites use application code, Laravel, Livewire, Sirius UI and Pest. The reference fixtures cover Pages and Dialogs, nested namespaces, a custom primary key and connection, factory-backed enum casts, remote select, policy denial, operation subsets and soft deletes.

If you published an earlier `pest.stub`, compare it with the current shipped template before regenerating. See [publishable stubs](STUBS.md).
