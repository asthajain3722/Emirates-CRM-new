# DB Leads — Single Flow (expanded import details)

This file documents the full DB Leads flow and contains an expanded, step-by-step import section (UI, JS, controller, and library internals) so you can follow exactly "what calls what".

## Key files

- Controller: [application/controllers/admin/Db_leads.php](application/controllers/admin/Db_leads.php)
- Views: [application/views/admin/db_leads/manage_db_leads.php](application/views/admin/db_leads/manage_db_leads.php), [application/views/admin/db_leads/import.php](application/views/admin/db_leads/import.php)
- Import library: [application/libraries/import/Import_db_leads.php](application/libraries/import/Import_db_leads.php)
- Shared modal container: [application/views/admin/includes/helpers_bottom.php](application/views/admin/includes/helpers_bottom.php)

---

## Overview

- Route: `admin/db_leads` → `Db_leads::index()`.
- The controller prepares data (statuses, sources, staff, campaigns) and loads `manage_db_leads`.
- `init_tail()` loads `scripts.php`, which includes `helpers_bottom.php` (injects the shared `#lead-modal`) and then global JS; after that the view includes `assets/js/db_leads.js`.

---

## Table rendering (DataTable)

1. `manage_db_leads` uses `render_datatable()` to emit a table with `data-url="admin/db_leads/table"`.
2. On page load global JS + `db_leads.js` initialize the DataTable and post to `admin/db_leads/table`.
3. `Db_leads::table()` delegates to `$this->app->get_table_data('db_leads')`, which loads `application/views/admin/tables/db_leads.php` to build and return JSON for the table.

---

## Modal flow (new / edit)

1. User calls `init_db_lead(id, isEdit)` (in `assets/js/db_leads.js`).
2. JS performs GET `admin/db_leads/db_lead/{id}` (with `?edit=true` when editing).
3. `Db_leads::db_lead($id)` on GET returns `json_encode(['leadView' => $this->_get_db_lead_data($id)])` where `_get_db_lead_data()` builds the modal HTML by loading `admin/db_leads/db_lead` view.
4. Client `_db_lead_init_data()` inserts `data.leadView.data` into `#lead-modal .data` and shows the modal.
5. Form submission posts to the same endpoint; controller handles create/update and returns JSON for the client to react to.

---

## Add / Update (save)

- Client posts the form to `Db_leads::db_lead($id)` (POST).
- The controller extracts POST, processes custom fields and field casting, validates developer/project, then inserts or updates via the model.
- Response is JSON; client shows success/error, closes modal and refreshes the DataTable.

---

## Delete & bulk actions

- Single delete: `Db_leads::delete($id)` checks permission then calls model `delete($id)` and redirects with alert messages.
- Bulk: `Db_leads::bulk_action()` accepts `ids`, `status`, `source`, `assigned`, `visibility`, `campaign_id`, `mass_delete` and updates/deletes via model methods; returns JSON summary when finished.

---

## Import — exact flow (UI → JS → Controller → Library)

This section explains the import end-to-end with exact function/method calls and the payloads involved.

### 1) UI and client behavior

- View: `application/views/admin/db_leads/import.php` renders a multipart form (`form_open_multipart($this->uri->uri_string(), ['id' => 'import_form'])`).
- Important form elements:
  - `file_csv` file input → uploaded as `$_FILES['file_csv']` on the server.
  - Hidden `db_leads_import = true` (form marker).
  - `status` select (server reads via `$this->input->post('status')`).
  - Buttons (both `type="button"`):
    - `.import.btn-import-submit` (click → submit form without `simulate`).
    - `.simulate.btn-import-submit` (click → append hidden `simulate=true` then submit).

- Global JS (`assets/js/main.js`) binds a click handler to `.btn-import-submit`:
  - If the clicked button has class `simulate` → the script appends `hidden_input('simulate', true)` to the form.
  - Then the handler calls `$('#import_form').submit()`.

Result: clicking "Simulate" sends POST with `simulate=true`, clicking "Import" sends POST without `simulate`.

### 2) Download sample control

- The view prints `$this->import->downloadSampleFormHtml()` which outputs a tiny form/button that POSTs `download_sample=true` to the same URL.
- When controller sees `download_sample === 'true'`, it calls `$this->import->downloadSample()` and the library streams a CSV to the client (headers + content).

### 3) Controller entrypoint: `Db_leads::import()`

Exact steps executed in `Db_leads::import()`:

1. Permission check: requires admin or the option to allow non-admin imports.
2. `$dbFields = $this->db->list_fields(db_prefix() . 'db_leads');` — gather table columns.
3. `$this->load->library('import/import_db_leads', [], 'import');` — load the importer as `$this->import`.
4. `$this->import->setDatabaseFields($dbFields)->setCustomFields(get_custom_fields('db_leads'));` — configure importer.
5. If `$this->input->post('download_sample') === 'true'` → `$this->import->downloadSample();` (streams CSV and exits).
6. If a file upload exists (`isset($_FILES['file_csv']['name']) && $_FILES['file_csv']['name'] != ''`):
   - `$this->import->setSimulation($this->input->post('simulate'))`
   - `->setTemporaryFileLocation($_FILES['file_csv']['tmp_name'])`
   - `->setFilename($_FILES['file_csv']['name'])`
   - `->perform()` — run the import process.
7. After `perform()` returns: `$data['total_rows_post'] = $this->import->totalRows();`.
8. If `!$this->import->isSimulation()` → show success alert with `$this->import->totalImported()` and redirect to `admin/db_leads/import`.
9. If simulation → do not redirect; the view will render simulation output using import helpers.

### 4) Import library public API (used by controller)

- `setDatabaseFields(array $fields)` — which DB columns to import.
- `setCustomFields(array $custom_fields)` — custom field definitions.
- `setSimulation(bool $flag)` — enable simulation mode.
- `setTemporaryFileLocation(string $tmpPath)` — path to uploaded file.
- `setFilename(string $name)` — original filename.
- `perform()` — run the import; implemented by `Import_db_leads::perform()`.
- `totalRows()` and `totalImported()` — reporting helpers.
- `isSimulation()` — whether the run was a simulation.

### 5) `Import_db_leads::perform()` — row-level processing (detailed)

This method does the row parsing, duplication checks, validation, casting and (when not simulation) DB insert.

Flow (in order):

1. `initialize()` — (base `App_import`) sets up CSV reading and internal state.
2. `$databaseFields = $this->getImportableDatabaseFields();` — ordered list of DB fields used for mapping.
3. Loop: `foreach ($this->getRows() as $rowNumber => $row)`:
   - Build `$insert = []` by iterating indexes 0..count($databaseFields)-1 and mapping `$insert[$databaseFields[$i]] = $row[$i]`after`checkNullValueAddedByUser()`.
   - If field `full_name` is empty → set to `'/'` (ensures required value).
   - Trim values with `trimInsertValues()`.
   - If empty `$insert` → skip row.
   - If `isDuplicateDbLead($insert)` → skip row (duplicate mobile/email check).
   - Call `incrementImported()` (internal counter).
   - If NOT simulation:
     - Ensure `dateadded` and `addedfrom` are set; set `status` from `$this->ci->input->post('status')`.
     - Default `is_public` to 0 if not provided.
     - Generate `hash` via `app_generate_hash()`.
     - Set `assigned = get_staff_user_id()` and `campaign_id = 0`.
     - Cast numeric fields (`bedroom`, `developer_id`, `project_id`) to ints when present.
     - Validate `project_id` belongs to `developer_id` (if mismatch → unset `project_id`).
     - Validate `custom_fields` JSON (if invalid → unset field).
     - Insert into DB: `$this->ci->db->insert(db_prefix() . 'db_leads', $insert); $id = insert_id();`.
   - Else (simulation): store `$this->simulationData[$rowNumber] = $insert` for preview.
   - Call `handleCustomFieldsInsert($id, $row, $i, $rowNumber, 'db_leads')` to prepare/persist custom fields (no persistence in simulation since `$id` is null).
   - If simulation and `$rowNumber >= $this->maxSimulationRows` → break out to limit preview size.

Notes:

- Duplicate detection is early, so duplicates are never counted as imported.
- `incrementImported()` / `totalImported()` provide import counts used by the controller.

### 6) Duplicate detection

- Implemented in `Import_db_leads::isDuplicateDbLead($data)`:
  - If `mobile_number` present and non-empty → `total_rows(db_prefix() . 'db_leads', ['mobile_number' => $mobile]) > 0` → duplicate.
  - If `email` present and non-empty → `total_rows(db_prefix() . 'db_leads', ['email' => $email]) > 0` → duplicate.

### 7) Simulation vs real import behavior in UI

- Simulation (POST with `simulate=true`):
  - No DB writes are performed.
  - `$this->import->simulationData` contains the parsed rows.
  - The controller does not redirect; the view renders simulation info via `$this->import->simulationDataInfo()` and `$this->import->createSampleTableHtml(true)`.

- Real import (POST without `simulate`):
  - Rows are validated and inserted; custom fields persisted.
  - Controller sets a success alert with `$this->import->totalImported()` and redirects back to the import page.

### 8) Download sample CSV — how sample values are defined

- The controller passes the DB column list (`$dbFields`) to the importer; `downloadSample()` uses that list to build CSV headers.
- `Import_db_leads` implements `*_formatSampleData()` methods for many fields. The base `downloadSample()` calls these methods to fill the sample row. Examples:
  - `email_formatSampleData()` → `uniqid() . '@example.com'`
  - `mobile_number_formatSampleData()` → `971501234567`
  - `full_name_formatSampleData()` → `John Doe`
  - `developer_id_formatSampleData()` / `project_id_formatSampleData()` → query first id or fallback to `1`.
  - `unit_type_formatSampleData()` → query first unit type name or fallback to `Apartment`.

The generated CSV contains the DB field headers and a single sample row using those methods.

### 9) Practical POST examples

- Download sample:
  - POST `/admin/db_leads/import` with `download_sample=true`.

- Simulate import:
  - POST `/admin/db_leads/import` (multipart)
  - fields: `db_leads_import=true`, `status=2`, `simulate=true`
  - `file_csv` = uploaded CSV

- Real import:
  - POST `/admin/db_leads/import` (multipart)
  - fields: `db_leads_import=true`, `status=2` (no `simulate`)
  - `file_csv` = uploaded CSV

### 10) Where to change behavior

- Change sample content: `application/libraries/import/Import_db_leads.php` → `*_formatSampleData()` methods.
- Change duplicate rules: `Import_db_leads::isDuplicateDbLead()`.
- Change mapping/processing: `Import_db_leads::perform()`.
- Change client behavior (simulate button): `application/views/admin/db_leads/import.php` and `assets/js/main.js` (handler for `.btn-import-submit`).

---

If you want, I can:

- Annotate `Import_db_leads.php` with inline comments linking to this section.
- Update `LEADS_VS_DB_LEADS_FLOW.md` to point to this file for import details.
