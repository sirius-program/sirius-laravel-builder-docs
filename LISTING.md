# Browse generated lists and details

For a read-only resource, deselect every mutation in the wizard. Both layouts still generate an Index with a searchable, paginated Sirius UI table and a **View** control for records the user can open.

| Layout | What happens when you choose View |
| --- | --- |
| Pages | Livewire navigates to the named detail route. Laravel binds the model through its route key, including a custom slug. |
| Dialogs | The detail dialog opens on the Index. Closing it returns you to the same table and search. |

## Choose what users can see

The reviewed fields supply the labels and values for both screens. Password fields, hashed casts, and the conventional password and remember-token columns are excluded. The display respects the model's hidden and visible attributes. Decimal values preserve their scale, enum options use their configured labels, and rich text appears as plain text.

Search matches eligible text columns. Select a sortable column heading to change the order. The table uses the model key to break ties across pages. On a model using SoftDeletes, the default listing shows active records. Choose **Yes** under **Is Trashed?** to inspect deleted records.

## Enforce access

When policy enforcement is enabled, implement the model policy's `viewAny` ability to open the Index and `view` to open individual records. Configure model global scopes for restrictions such as tenant membership. The listing queries those scopes, while the detail component also checks the individual record's policy. Granting `viewAny` makes the scoped rows' display columns visible in the list.

Row controls follow the operations chosen in the wizard and the record's policy. Delete applies to active records. Restore and permanent deletion apply to trashed records. For persistence and policy customization, see [generated actions](ACTIONS.md).

## Customize the generated resource

Edit the generated `ResourceTable.php` to adjust columns, search or sorting for a single resource. Its sibling Blade views control the detail presentation and row actions. To change the table template for future resources, [publish the generation stubs](STUBS.md) and edit `table.stub`.

## Row controls and feedback

Generated pages use Sirius Cards. Hover or focus a row icon for its action label. View and Edit use navigable links when they open another page. Dialog and mutation actions use buttons. Delete, Restore and Permanent Delete each open a confirmation alert with Cancel available. Successful mutations show a toast. Failures show an alert and report the exception on the server.

## Translate generated screens

Builder uses the reviewed resource name in headings, confirmation alerts, success messages, breadcrumbs and table summaries. For example, generating a resource named `User` gives **Delete user?** and **User deleted.** A nested resource such as `Admin\PurchaseOrder` uses **purchase order**. URLs and translation lookups use the reviewed name even if the model has a different name.

The first generation creates `lang/en/sirius-crud.php`. Subsequent runs preserve the application's file. Edit this file to customize the default wording, or add a locale such as `lang/id/sirius-crud.php`. Access messages through application keys such as `sirius-crud.completed.delete`.

~~~php
<?php

return [
    'confirm' => ['delete' => 'Hapus :resource?'],
    'completed' => ['delete' => ':Resource berhasil dihapus.'],
];
~~~

In `lang/id.json`, supply the singular and plural resource labels, custom field labels, and enum option labels. Keep stored option values unchanged.

~~~json
{
    "user": "pengguna",
    "users": "pengguna",
    "Email address": "Alamat email",
    "Yes": "Ya",
    "No": "Tidak",
    "Include :column?": "Sertakan :column?"
}
~~~

Wizard prompts and review captions also accept English source strings in the same JSON file. Keep placeholders such as `:column` when translating a prompt.

For a User resource, this produces **Hapus pengguna?** and **Pengguna berhasil dihapus.** Laravel resolves messages at request time, so editing translations requires no regeneration. Sirius UI supplies its own table controls and pagination translations. Validation rules use the application's Laravel validation translations.

Generated Create, View and Edit dialog buttons keep the same button element and replace its icon with the Sirius spinner while Livewire loads the dialog contents. The first click starts the request. Further Create, View or Edit clicks are ignored until it finishes, and the dialog opens once its content is ready. A failed load opens a Sirius danger alert. Create and Update submit buttons and Delete, Restore and Permanent Delete confirmation buttons replace their action icon with a spinner while their own request is pending. Cancel uses an X icon in both layouts.

Create, detail and edit pages put their title in the card header. Both layouts group each detail value with its label. The detail page includes a Back button to the resource index. Forms place Cancel on the left and Submit on the far right. Keyboard focus reaches Submit before Cancel.

The generated index groups the table, dialogs, alerts and success toasts in order. Toast titles and messages use the Sirius UI base font size and keep their size and alignment while a confirmation alert is open.

### Upgrade an existing resource

Regenerate the related pages, actions, routes and breadcrumbs together. If your application already owns a sirius-crud translation file, add the `back` key with the label for the Back button. When calling a generated route with named parameters, replace `route('users.show', ['record' => $user])` with `route('users.show', ['user' => $user])`. Passing the model positionally still works. Review published table stubs against the shipped template to pick up the resource label used when there are no visible columns.

The generated ResourceTable uses Sirius UI's RowNumberColumn to number rows across pages. Refresh any published table stub when upgrading to Sirius UI 0.1.2. The No. and Actions columns are centered and fixed at 50px and 160px. Number and currency columns align right. Boolean cells use Sirius badges with translated Yes (success) and No (danger) labels. Null values leave the cell empty.

## Filters and bulk actions

Both index layouts use the Sirius table filter menu. Search and active filters apply together before pagination. Use Start or End independently to include the boundary. Time inputs cover the selected minute, and both times belong to the same day. Datetimes use the application time zone. Numbers and currency match exact values, text uses a partial match, and enum and remote options match stored values. A blank boolean filter includes both Yes and No.

For a SoftDeletes model, **Is Trashed?** appears just above Reset filters and starts at No. Clear it for All, or select Yes to see deleted rows. Reset returns to No. Deleted rows use the theme's danger text color. Badges and action buttons keep their own colors.

Select rows individually, or use the header checkbox for the current page. Changing pages and sorting preserve selection. Searching or changing filters clears it. The Sirius dropdown lists the generated operations permitted for every selected row. Select only active rows for Delete or only deleted rows for Restore and Permanent Delete. The confirmation shows the selected count. Cancel preserves selection.

The generated BulkAction sends all selected keys to one operation. Its action locks the scoped models in primary-key order with one SELECT on the model connection. Each loaded model passes through its own authorization and Eloquent events inside the same transaction. Each model still has its own write. A missing row, changed deletion state, denied policy or failed save rolls back the batch. The failure alert preserves the selection for review. Success clears the selection and shows one count toast.

Regenerate the resource and review published table stubs to apply these features to existing resources. Filter labels, selection notices and count messages support Laravel application translations.

## Shared table defaults

The generator creates `App\Traits\DefaultTableColumns` and `App\Traits\DefaultTableFilters` once per application. They use the model, field metadata and view names on each ResourceTable. Override `columns()` or `filters()` on a resource to customize just that table.

Use `App\Enums\YesNo::options()` for translated Yes and No choices. Both `App\Enums\YesNo` and `App\Enums\Operation` provide `translatableLabel()` and `buttonVariant()`. Sirius Blade components use the variant for boolean badges and bulk confirmation buttons. The operation enum also supplies icons and count messages.

When upgrading an existing application, merge the current enum stubs into your shared enums and update any published boolean badge template to call `buttonVariant()` before regenerating.

Review existing shared files before upgrading. Regeneration preserves your changes. Publish the current stubs and merge any required methods into your application. The generated code runs with Sirius UI installed as a production dependency and Builder installed only for development.
