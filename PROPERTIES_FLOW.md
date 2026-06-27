# Properties — Single Flow (expanded import details)

This file documents the full Properties flow and contains an expanded, step-by-step section covering UI, JS, controller, model, and import internals so you can follow exactly "what calls what".

## Key files

- Controller: [application/controllers/admin/Properties.php](application/controllers/admin/Properties.php)
- Views: [application/views/admin/properties/manage_properties.php](application/views/admin/properties/manage_properties.php), [application/views/admin/properties/property.php](application/views/admin/properties/property.php), [application/views/admin/properties/import.php](application/views/admin/properties/import.php)
- Table Data: [application/views/admin/tables/properties.php](application/views/admin/tables/properties.php)
- Model: [application/models/Properties_model.php](application/models/Properties_model.php)
- Import library: [application/libraries/import/Import_properties.php](application/libraries/import/Import_properties.php)
- JS: [assets/js/properties.js](assets/js/properties.js)
- Helper: [application/helpers/upload_helper.php](application/helpers/upload_helper.php) (`handle_property_images()`)
- Shared modal container: [application/views/admin/includes/helpers_bottom.php](application/views/admin/includes/helpers_bottom.php)

---

## Overview

- Route: `admin/properties` → `Properties::index()`.
- The controller prepares data (staff list) and loads `manage_properties`.
- `init_head()` outputs head assets; view body is rendered; `init_tail()` loads `scripts.php`, which includes `helpers_bottom.php` (injects the shared `#lead-modal` used for property add/edit) and then global JS.
- After `init_tail()`, the view includes `assets/js/properties.js` for module-specific behavior.

---

## Table rendering (DataTable)

1. `manage_properties.php` uses `render_datatable()` to emit a table with id `table-properties` and columns for property fields.
2. On page load, `properties.js` calls `initDataTable('.table-properties', admin_url + 'properties/table', ...)` with filter selectors.
3. The DataTable posts to `admin/properties/table`.
4. `Properties::table()` calls `$this->app->get_table_data('properties')`, which loads `application/views/admin/tables/properties.php`.
5. `properties.php` (table view) queries the DB via `Properties_model`, formats columns (price formatting, status labels, agent names, thumbnail preview), and returns JSON.
6. Filter dropdowns (`#view_property_type`, `#view_property_status`, `#view_unit_type`, `#view_assigned_agent`, date inputs) have `change` handlers that call `.DataTable().ajax.reload()`.

---

## Modal flow (new / edit)

### 1. Triggering the modal

- **New Property button**: `onclick="init_property(); return false;"` (in `manage_properties.php` line 8).
- **Edit row**: An edit link calls `init_property(id, true)`.

### 2. `init_property(id, isEdit)` (in `properties.js`)

```javascript
function init_property(id, isEdit) {
  if ($("#task-modal").is(":visible")) {
    $("#task-modal").modal("hide");
  }
  if (init_property_modal_data(id, undefined, isEdit)) {
    $("#lead-modal").modal("show");
  }
}
```

- Hides any visible task modal.
- Calls `init_property_modal_data(id, url, isEdit)` which performs a GET request.
- If successful, shows the `#lead-modal` (defined in `helpers_bottom.php`).

### 3. `init_property_modal_data(id, url, isEdit)` — GET request

```javascript
function init_property_modal_data(id, url, isEdit) {
  var requestURL =
    (typeof url != "undefined" ? url : "properties/property/") +
    (typeof id != "undefined" ? id : "");
  if (isEdit === true) {
    requestURL += "?edit=true";
  }
  requestGetJSON(requestURL)
    .done(function (response) {
      _property_init_data(response, id);
    })
    .fail(function (data) {
      alert_float("danger", data.responseText);
    });
  return true;
}
```

- For **new**: GET `admin/properties/property`.
- For **edit**: GET `admin/properties/property/{id}?edit=true`.

### 4. Controller: `Properties::property($id)` — GET (no POST data)

```php
echo json_encode([
    'propertyView' => $this->_get_property_data($id),
]);
```

- Calls `_get_property_data($id)` which:
  - Loads staff members for assignment dropdown.
  - If `$id` is numeric, loads existing property from DB via `Properties_model::get($id)`.
  - Loads property types, unit types, statuses, purposes from model helpers.
  - Returns `['data' => $this->load->view('admin/properties/property', $data, true)]`.

### 5. `_property_init_data(response, id)` — Client inserts modal HTML

```javascript
function _property_init_data(data, id) {
  var $leadModal = $("#lead-modal");
  $leadModal.find(".data").html(data.propertyView.data);
  $leadModal.modal({ show: true, backdrop: "static" });
  init_selectpicker();
  init_datepicker();
  validate_property_form();
}
```

- Injects the HTML (form) into `#lead-modal .data`.
- Shows the modal with static backdrop.
- Initializes select pickers and date pickers.
- Calls `validate_property_form()` to set up client-side validation.

### 6. Form initialization inside `property.php`

When the modal HTML loads, it includes a `<script>` block that runs on `$(function() { ... })`:

- **TinyMCE**: Initialized for `#description` and `#near_by_locations`:

  ```javascript
  if (typeof tinymce !== "undefined") {
    tinymce.remove("#description");
    tinymce.remove("#near_by_locations");
    init_editor("#description");
    init_editor("#near_by_locations");
  }
  ```

- **Dropzone instances**: Created for image uploads:
  - `thumbnailDropzone` for `#thumbnail-form`
  - `masterplanDropzone` for `#masterplan-form`
  - `architectureDropzone` for `#architecture-form`
  - `lobbyDropzone` for `#lobby-form`
  - `interiorDropzone` for `#interior-form`

- **Payment Plans**: `initPaymentPlans()` parses `#payment_plans_json` (hidden input with existing JSON) and builds editable rows in `#payment-plans-container`.

- **Amenities**: `initAmenities()` parses `#amenities_json` and builds editable rows in `#amenities-container`, each with a file input for images.

- **Price formatting**: `#price_display` shows formatted value; updates hidden `#price` on input.

---

## Add / Update (save)

### Client side: `property_form_handler(form)`

1. **Sync TinyMCE**: `tinymce.triggerSave()` — forces editor content into textareas.
2. **Collect JSON data**:
   - `collectPaymentPlansData()` — scrapes payment plan rows from DOM, builds array, stores JSON in `#payment_plans_json`.
   - `collectAmenitiesData()` — scrapes amenity rows, builds array, stores JSON in `#amenities_json`.
3. **FormData construction**: `new FormData(form[0])` — captures all form fields including hidden JSON inputs.
4. **Append Dropzone images**:
   - `thumbnailDropzone.getQueuedFiles()[0]` → `formData.append("thumbnail", file)`.
   - `masterplanDropzone.getQueuedFiles()[0]` → `formData.append("master_plan_image", file)`.
   - `architectureDropzone.getQueuedFiles()` → loop and `formData.append("architecture_images[]", file)`.
   - Same for lobby and interior.
5. **Append amenity images**:
   - Iterates `#amenities-container .amenity-item`, finds `.amenity-image-input` file inputs.
   - `formData.append("amenity_images[" + index + "]", file)`.
6. **AJAX POST** to form action (`admin/properties/property` or `admin/properties/property/{id}`):
   - `contentType: false`, `processData: false` for multipart.
7. **Response handling**:
   - On success: show alert, reload DataTable, hide modal.
   - On error: show error alert, re-enable submit button.

### Controller side: `Properties::property($id)` — POST

1. **Extract POST data**: `$data = $this->input->post();`.
2. **HTML purification**:
   - `$data['description'] = html_purify($this->input->post('description', false));`
   - `$data['near_by_locations'] = html_purify($this->input->post('near_by_locations', false));`
3. **Amenity image processing**:
   - `$data = $this->_process_amenity_images($data, $id != '' ? $id : null);`
   - This method:
     - If updating existing property: calls `_delete_old_amenity_images($id, $amenities)` to remove images no longer in use.
     - Uploads files from `$_FILES['amenity_images']` to `uploads/property/amenities/`.
     - Updates `image_url` field in each amenity object.
     - Re-encodes `$data['amenities']` to JSON.
4. **Database operation**:
   - **Add (id empty)**: `$id = $this->properties_model->add($data);`
   - **Update (id present)**: `$this->properties_model->update($data, $id);`
5. **Property image uploads** (after DB save):
   - Calls `handle_property_images($id)` (from `upload_helper.php`).
   - This handles `$_FILES['thumbnail']`, `$_FILES['master_plan_image']`, `$_FILES['architecture_images']`, `$_FILES['lobby_images']`, `$_FILES['interior_images']`.
   - **Replace logic**: If new images uploaded, deletes old images from disk before saving new ones.
   - Returns array of new image paths.
   - Controller merges result into data and calls `update()` again if needed.
6. **Response**: JSON with `success`, `propertyid`, `message`.

---

## Delete & bulk actions

### Single delete

- Route: `admin/properties/delete/{id}`.
- `Properties::delete($id)`:
  - Permission check (`has_permission('properties', '', 'delete')`).
  - Calls `Properties_model::delete($id)`.
  - Model deletes DB row and logs activity.
  - Controller redirects with alert.

### Bulk action

- JS: `_table_bulk_actions('.table-properties', 'properties')` sets up mass delete.
- `#mass_delete` click handler collects checked IDs and POSTs to `admin/properties/bulk_action`.
- `Properties::bulk_action()`:
  - Loops `$ids` array.
  - If `mass_delete`: calls `Properties_model::delete($id)` for each.
  - Otherwise handles bulk status/agent updates.
  - Sets alert with count.

---

## Import — exact flow (UI → JS → Controller → Library)

This section explains the import end-to-end with exact function/method calls and payloads involved.

### 1) UI and client behavior

- View: `application/views/admin/properties/import.php` renders a multipart form (`form_open_multipart($this->uri->uri_string(), ['id' => 'import_form'])`).
- Important form elements:
  - `file_csv` file input → uploaded as `$_FILES['file_csv']` on server.
  - Hidden `properties_import = true` (form marker).
  - Buttons:
    - `.import.btn-import-submit` (click → submit form without `simulate`).
    - `.simulate.btn-import-submit` (click → append hidden `simulate=true` then submit).

- Global JS (`assets/js/main.js`) binds a click handler to `.btn-import-submit`:
  - If button has class `simulate` → appends `hidden_input('simulate', true)`.
  - Then submits `$('#import_form')`.

### 2) Download sample control

- The view prints `$this->import->downloadSampleFormHtml()` which outputs a form/button that POSTs `download_sample=true`.
- Controller checks: if `$this->input->post('download_sample') === 'true'`, calls `$this->import->downloadSample()`.
- Library streams CSV to client (headers + content) and exits.

### 3) Controller entrypoint: `Properties::import()`

Exact steps:

1. Permission check: admin or `allow_non_admin_members_to_import_properties` option.
2. `$dbFields = $this->db->list_fields(db_prefix() . 'properties');` — get table columns.
3. `$this->load->library('import/import_properties', [], 'import');` — load importer as `$this->import`.
4. `$this->import->setDatabaseFields($dbFields)->setCustomFields(get_custom_fields('properties'));` — configure.
5. If `download_sample === 'true'` → `$this->import->downloadSample();` (streams CSV, exits).
6. If file uploaded (`$_FILES['file_csv']`):
   - `$this->import->setSimulation($this->input->post('simulate'))`
   - `->setTemporaryFileLocation($_FILES['file_csv']['tmp_name'])`
   - `->setFilename($_FILES['file_csv']['name'])`
   - `->perform()` — run import.
7. After `perform()`: `$total_imported = $this->import->totalImported();`.
8. If not simulation: show success alert, redirect to `admin/properties/import`.
9. If simulation: do not redirect; view renders simulation output.

### 4) Import library public API (used by controller)

- `setDatabaseFields(array $fields)` — which DB columns to import.
- `setCustomFields(array $custom_fields)` — custom field definitions.
- `setSimulation(bool $flag)` — enable simulation mode.
- `setTemporaryFileLocation(string $tmpPath)` — path to uploaded file.
- `setFilename(string $name)` — original filename.
- `perform()` — run import; implemented by `Import_properties::perform()`.
- `totalRows()` and `totalImported()` — reporting helpers.
- `isSimulation()` — whether run was simulation.

### 5) `Import_properties::perform()` — row-level processing (detailed)

This method does row parsing, validation, casting, and (when not simulation) DB insert.

Flow (in order):

1. `initialize()` — (base `App_import`) sets up CSV reading and internal state.
2. `$databaseFields = $this->getImportableDatabaseFields();` — ordered list of DB fields used for mapping.
3. Loop: `foreach ($this->getRows() as $rowNumber => $row)`:
   - Build `$insert = []` by mapping `$insert[$databaseFields[$i]] = $row[$i]` after `checkNullValueAddedByUser()`.
   - `trimInsertValues()` — trim whitespace.
   - If empty `$insert` → skip row.
   - Call `incrementImported()`.
   - If NOT simulation:
     - Ensure `dateadded`, `addedfrom` are set.
     - Handle `handover_date` → `to_sql_date()` or null.
     - Cast `latitude`, `longitude` to float or null.
     - HTML purify `description`, `near_by_locations`.
     - **JSON validation for `payment_plans`**:
       - `json_decode()` the value.
       - If valid array: re-encode; else set to `'[]'`.
     - **JSON validation for `amenities`**:
       - Same logic as payment_plans.
     - `$this->ci->db->insert(db_prefix() . 'properties', $insert);`
     - `$id = $this->ci->db->insert_id();`
   - Else (simulation): store `$this->simulationData[$rowNumber] = $insert`.
   - `handleCustomFieldsInsert($id, $row, $i, $rowNumber, 'properties')`.
   - If simulation and `$rowNumber >= $this->maxSimulationRows` → break.

### 6) Simulation vs real import behavior in UI

- **Simulation** (POST with `simulate=true`):
  - No DB writes.
  - `$this->import->simulationData` contains parsed rows.
  - Controller does not redirect; view renders simulation info via `$this->import->simulationDataInfo()` and `$this->import->createSampleTableHtml(true)`.

- **Real import** (POST without `simulate`):
  - Rows validated and inserted.
  - Controller sets success alert with `$this->import->totalImported()` and redirects back.

### 7) Download sample CSV — how sample values are defined

- Controller passes DB column list to importer.
- `downloadSample()` uses that list to build CSV headers.
- `Import_properties` implements `*_formatSampleData()` methods for fields:
  - `property_type_formatSampleData()` → `'Off-plan'`
  - `purpose_formatSampleData()` → `'For Sale'`
  - `price_formatSampleData()` → `'1850000'`
  - `payment_plans_formatSampleData()` → `''` (empty — user adds JSON manually)
  - `amenities_formatSampleData()` → `''` (empty)
  - etc.

### 8) Practical POST examples

- **Download sample**:
  - POST `/admin/properties/import` with `download_sample=true`.

- **Simulate import**:
  - POST `/admin/properties/import` (multipart)
  - fields: `properties_import=true`, `simulate=true`
  - `file_csv` = uploaded CSV

- **Real import**:
  - POST `/admin/properties/import` (multipart)
  - fields: `properties_import=true` (no `simulate`)
  - `file_csv` = uploaded CSV

### 9) Where to change behavior

- **Change sample content**: `Import_properties.php` → `*_formatSampleData()` methods.
- **Change JSON validation**: `Import_properties::perform()` → JSON handling block.
- **Change mapping/processing**: `Import_properties::perform()`.
- **Change client behavior (simulate button)**: `application/views/admin/properties/import.php` and `assets/js/main.js`.

---

## Advanced form features (special handling)

### Rich Text Fields (TinyMCE)

- Fields: `description`, `near_by_locations`.
- Initialized in `property.php` via `init_editor()`.
- Before form submit: `tinymce.triggerSave()` syncs editor content to textarea.
- Server: `html_purify()` sanitizes.

### JSON Structure Fields (Dynamic Builders)

#### Payment Plans

- UI: `#payment-plans-container` with dynamic rows.
- Each plan has: `plan_name`, `EOI`, `condition`, `steps[]`.
- Steps have: `percentage`, `description`.
- Stored in: hidden `#payment_plans_json`.
- `collectPaymentPlansData()` reads DOM and updates hidden input before submit.

#### Amenities

- UI: `#amenities-container` with dynamic rows.
- Each amenity has: `name`, `description`, file input for image.
- Existing images shown as thumbnails with "Current" label.
- New images preview with "New" label.
- Stored in: hidden `#amenities_json`.
- Images handled separately via `amenity_images[]` in FormData.
- Controller: `_process_amenity_images()` uploads images and updates `image_url` in JSON.

### Image Uploads (Dropzone + File Inputs)

#### Project Images (Dropzone)

- Single: `thumbnail`, `master_plan_image`.
- Multiple: `architecture_images`, `lobby_images`, `interior_images`.
- Dropzones initialized with `autoProcessQueue: false` (files collected on submit).
- `property_form_handler()` reads queued files and appends to FormData.
- `handle_property_images($id)` in `upload_helper.php`:
  - Creates upload path `uploads/property/{id}/`.
  - **Replace behavior**: deletes existing images before saving new ones.
  - Returns array of new URLs.

#### Amenity Images (File Inputs)

- Part of amenity dynamic rows.
- File inputs with class `.amenity-image-input`.
- Collected in FormData as `amenity_images[{index}]`.
- `_process_amenity_images()` in controller:
  - Compares old vs new amenities to delete orphaned images.
  - Uploads new images to `uploads/property/amenities/`.
  - Updates `image_url` in JSON array.

---

## helpers_bottom.php — Shared Modal Container

Located at `application/views/admin/includes/helpers_bottom.php`:

```php
<!-- Lead Data Add/Edit-->
<div class="modal fade lead-modal" id="lead-modal" tabindex="-1" role="dialog">
  <div class="modal-dialog <?php echo get_option('lead_modal_class'); ?>">
    <div class="modal-content data">
    </div>
  </div>
</div>
```

- This modal is used by Properties (and DB Leads, Leads) for add/edit forms.
- `init_tail()` includes this file via `scripts.php`.
- When `init_property()` is called, the property form HTML is injected into `#lead-modal .data`.
- The modal class can be configured via `lead_modal_class` option.

---
