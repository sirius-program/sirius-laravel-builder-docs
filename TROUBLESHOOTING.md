# Troubleshooting

## Model or table missing

Run `php artisan make:crud --check`. Confirm that the model autoloads from the configured discovery directory and that its own connection contains its migrated table. The table name comes from Eloquent. Review [discovery](DISCOVERY.md) and [database inspection](DATABASE_INSPECTION.md) for custom keys and connections.

## Forbidden after generation

Check route middleware, the authenticated actor and the model policy. A scaffolded policy denies access until you implement its abilities. Configure viewAny and view for reads, then enable each intended write separately. See [operations and policies](ACTIONS.md).

## Unexpected validation or fixture failures

Check the model's fillable attributes, custom casts, required relationships and sample values. Supply an authorized related record for a remote select. A `crudFixture` can supply data when the model has no factory. See [fields and validation](FIELD_CONFIGURATION.md) and [testing](GENERATED_TESTS.md).

## Conflicts or an outdated configuration

Use `--dry-run` to inspect managed routes and file conflicts. If the database or model changes, review the wizard again and export a fresh configuration. Inspect every overwrite target before passing it to automation. See [file generation](GENERATION.md).

## Demo books or select options missing

Run `php artisan migrate` when setting up the docs application to create its dedicated demo table. Keep the session cookie enabled. An expired session starts a fresh library. In the demo, choose **Reset demo library** and confirm to restore the two sample books. For a remote select in your own app, inspect its same-origin response and its selected-value lookup.
