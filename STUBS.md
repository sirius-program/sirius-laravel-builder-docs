# Customize generated templates

Run this in the Laravel application that requires Builder:

~~~shell
php artisan vendor:publish --tag=sirius-builder-stubs
~~~

Open the generated files in **stubs/sirius-builder** (configurable through **sirius-builder.paths.stubs**). Each file overrides only its matching package template. To use the shipped version again, remove that individual override. Publishing again fills in missing files and keeps existing ones. Laravel's **--force** replaces customized files.

For example, wrap the content of **view.stub** in an article:

~~~blade
<article class="resource-page">
    %{content}%
</article>
~~~

The interactive wizard previews the plan. Generate applies the reviewed templates and route registrations. See [generation and recovery](GENERATION.md). Publishing writes only the template files.

## Template contract (version 1)

Use the exact placeholders below, including the surrounding **%{** and **}%**. Each is required and may be repeated. Rendering substitutes values once and preserves Blade expressions in the template. Unknown or malformed tokens and missing inputs raise errors. PHP templates are syntax-checked after substitution. Override files are trusted application source.

| File | Placeholders and context |
| --- | --- |
| resolves-action-models.stub | Shared App\Traits\ResolvesActionModels trait for single and bulk key resolution. No placeholders. |
| action.stub | traits inserts the resolver in Delete, Restore and Force Delete actions. namespace and class are PHP identifiers. parameters is the method parameter list, return_type the PHP return type, and body the handle method statements. |
| validation.stub | namespace, class and methods define the resource’s shared Laravel rules, messages and display labels. |
| policy.stub | namespace and class identify the missing policy. methods contains the reviewed abilities with deny-by-default implementations. |
| livewire.stub | namespace and class identify the component. members contains its PHP members. view is the quoted PHP expression for the view name. |
| default-table-columns.stub and default-table-filters.stub | Shared table traits in App\Traits. No placeholders. |
| yes-no.stub and operation.stub | Application enums in App\Enums. No placeholders. |
| bulk-actions.stub | Sirius dropdown items and teleported confirmation alerts. namespace selects the Blade component prefix. |
| bulk-write.stub | actions maps selected operation names to action classes. |
| table-bulk.stub | model, scope, bulk_view, bulk_action, eligibility, permission and operations configure selection and submission. |
| displays-fields.stub | Complete PHP source for the shared App\Traits\DisplaysFields trait, including all display formatters. No placeholders. |
| number, json, floating, temporal, check, password, verify-password and clean stubs | Method fragments with no placeholders. The generator includes the fragments needed by the selected fields. |
| boolean-badge.stub | namespace selects the configured Sirius Badge component for translated boolean values. |
| table.stub | namespace and model identify the generated table and its Eloquent model. fields defines display columns, guard authorizes listing, query returns the scoped builder, members adds optional filters and action methods, actions_view identifies the row controls, and boolean_view renders boolean cells. |
| view.stub | content is rendered Blade markup inside the root element. |
| pest.stub | namespace and model identify the suite and Eloquent class. access configures the test actor and validation assertions. input and prepare build fixture data. tests contains the operation-specific Pest examples. Compare older published versions before regenerating. |
| breadcrumb.stub | name is the quoted route name, parameters extend the callback after the trail argument (including a leading comma when present), and body defines the trail. This is a PHP fragment. |
| field.stub | namespace and component select the Sirius Blade tag. id also supplies the stable wire key. binding is the Livewire property path. label is a PHP string expression and attributes contains the control-specific Blade attributes. |

When upgrading a published `table.stub`, merge the current template before regenerating. Remove the old `render()` override and replace the number column's `view` with its `format` callback. ResourceTable uses the standard Sirius table view and numbers rows directly. Previously generated `table-layout.blade.php` and `row-number.blade.php` can be removed after checking for custom references.

For a previously published validation stub, change the literal declaration `final class ResourceValidation` to `final class %{class}%` so each resource receives its own class name.

After upgrading Builder, compare each override with its counterpart in **vendor/sirius/laravel-builder/stubs** and incorporate any new placeholders. Compare before force-publishing.

## Field examples

A password named **secret** in scope **product** binds to **form.secret** and **form.secret_confirmation** with distinct IDs. Its confirmation uses the wizard label. Initialize both properties empty when editing a record. Selects render enum options as value/label records and keep string IDs, including leading zeros. A remote select receives **search-url** only when the developer supplies an endpoint.

Currency exposes an unformatted decimal string. Date/time fields use the Sirius datetime picker. Sirius UI 0.1.1 accepts a limited set of input types, so email and URL use its text input with the corresponding inputmode and field validation. The renderer uses the configured Blade namespace and explicit error keys. Give each mounted form a distinct stable scope when rendering the same resource more than once.

## Customize the shared display trait

The first resource creates `app/Traits/DisplaysFields.php`. Every generated table and detail view uses this application trait with its own field definitions. A later resource can display booleans, decimals or rich text even if the first resource contains only text fields. Rich text still requires HTML Purifier in production.

When the trait already exists, the wizard skips it and shows maintenance instructions in the review. To refresh only the published display stub, run:

~~~shell
php artisan vendor:publish --tag=sirius-builder-display-stub --force
~~~

Compare `stubs/sirius-builder/displays-fields.stub` with your application trait, copy the entire stub into `app/Traits/DisplaysFields.php`, then reapply your local changes. The publish destination follows `sirius-builder.paths.stubs`. The command replaces the published display stub; it leaves the application trait and other published stubs intact.
