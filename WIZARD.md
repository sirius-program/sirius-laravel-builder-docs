# Interactive CRUD wizard

Run `php artisan make:crud` in an interactive terminal inside your Laravel application. Use `--check` for a noninteractive prerequisite check.

To skip the model picker, run `php artisan make:crud --model=User`. For nested models, use `--model='Admin\Category'` or `--model='App\Models\Admin\Category'`. Use the exact class name from the configured models directory. The remaining wizard questions are interactive. Add `--dry-run` to preview the selected resource.

1. Search the discovered Eloquent models, including names such as `Client\\Product`. Accept the model-relative resource name or enter another PHP identifier. The table defaults to the selected model's `getTable()` on its own connection.
2. Choose which supported columns to include, then set their labels and field types. When the model guards a column, the prompt reads `Include name? (Not mass assignable)`. The review lists any guarded columns you selected under **Warnings & conflicts**. For a password, accept **Confirm {label}** or enter your own confirmation label. For a select, enter a same-origin endpoint or leave it blank to configure later. Choosing a compatible PHP enum supplies the options from its cases.
3. Accept or edit shared, Create, and Update validation rules using pipes. The wizard retains structured constraints such as uniqueness and foreign keys.
4. Choose pages or dialogs, then select write operations. Index and detail are always available. Page mode previews separate GET routes. Dialog mode previews one Index URL. Soft-deleting models additionally offer restore and permanent delete.
5. Review the URL and route-name prefixes, authentication, policy, optional policy scaffold, and browser tests. When Diglactic has several existing breadcrumb files, choose the target. The review shows planned trails and their parents.
6. Inspect the proposed routes, files, conflicts, and fields. **Edit a section** revisits an answer group. **Restart** returns to model selection. **Cancel** exits successfully. **Generate** applies the reviewed files and routes. Use **php artisan make:crud --dry-run** to preview only. See [file generation and recovery](GENERATION.md). To keep your decisions, start the wizard with `--export`.

On native Windows, the Laravel Prompts fallback presents choices through Symfony Console. Enter multiple choices as a comma-separated list. Use WSL for the rich keyboard interface. Add `--no-ansi` for plain output.

## Reading the review

Read the sections in order: **Resource**, **Access**, **Fields & validation**, **Routes & breadcrumbs**, and **Planned files**. When there are schema warnings, omitted required columns, a blocking policy, or conflicts, **Warnings & conflicts** lists them at the end. Each field groups its Create and Update rules, constraints, options, confirmation label, and notes together. Section headings are bold cyan and field names are bold. With `--no-ansi`, blank lines and indentation preserve the same grouping.

## Saved configurations and CI

Run the wizard once with a project-relative JSON path. Choose **Generate** to save the reviewed configuration alongside the generated files. **Cancel** and `--dry-run` leave both untouched.

~~~shell
php artisan make:crud --model=User --export=crud/user.json
~~~

Use forward slashes and a path inside the application. Builder creates missing parent directories on success. Paths that traverse directories, follow symlinks or target vendor, storage or bootstrap/cache are rejected.

### Review or replay

~~~shell
php artisan make:crud --import=crud/user.json
php artisan make:crud --import=crud/user.json --dry-run --no-interaction
php artisan make:crud --import=crud/user.json --no-interaction
~~~

The first command shows the plan and asks for confirmation. The second previews it without prompts or writes. The third applies it without prompts. The saved model replaces the model picker, so omit `--model` when importing. To save a second copy, combine `--import` with a different `--export` path.

In CI, install development dependencies including Builder, prepare the model's database schema, and use the same application settings and stub versions as the reviewed run. Only replay trusted, reviewed configurations. Run the preview before applying changes. A dry run lists overwrite conflicts without approving them. A write exits with code 1 if any conflict remains unapproved. Use one exact path per option after reviewing the diff.

~~~shell
php artisan make:crud --import=crud/user.json --no-interaction --overwrite=app/Actions/User/CreateAction.php --overwrite=app/Actions/User/UpdateAction.php
~~~

Wildcards, duplicates and paths outside the current conflict list fail. Remove approvals when the files are identical again. An existing JSON export follows the same rules. No flag overrides a route collision, an edited managed block or a missing dependency.

### Version 1 format

The package ships `resources/crud-v1.schema.json`. All keys are required. Keep unused nullable values as JSON null. The ordered `fields` array holds selected columns, labels, types, controls, enum classes, endpoints, password confirmation labels and pipe-separated shared, Create and Update rules. An empty `operations` list keeps Index and detail only. Layout, route prefixes, authentication, policy decisions, browser tests and the optional breadcrumb file complete the definition.

Builder reads schema metadata and rebuilds validation constraints and enum options on import. The `schema` fingerprint covers the database driver, column and key metadata, model casts, fillable status, route key, SoftDeletes and relevant Builder settings. If it changes, inspect the difference and export a fresh configuration through the wizard. Keep the fingerprint intact. Missing decisions, unknown versions, unavailable models, incompatible mappings, unresolved policies and invalid breadcrumb targets stop generation.

The export omits connection credentials, row values, database defaults and password input. Use plain same-origin endpoint paths without query strings or fragments. Keep secrets out of labels, paths and custom validation rules, which are saved verbatim.
