# Property Email Modal Flow

## Invoice Flow (Reference Implementation)

1. **Index Page** (`invoices/manage.php`):
   - Contains `<div id="invoice" class="hide"></div>` container
   - Contains `<div id="modal-wrapper"></div>` for dynamic modals
   - Calls `init_invoice(id)` which triggers AJAX load

2. **AJAX Load** (`main.js`):
   - `init_invoice(id)` → `load_small_table_item()` → GET `invoices/get_invoice_data_ajax/{id}`
   - Response HTML injected into `#invoice` div

3. **Controller** (`Invoices::get_invoice_data_ajax`):
   - Fetches invoice data
   - Loads `invoice_preview_template.php` view
   - Returns complete HTML including modal

4. **Preview Template** (`invoice_preview_template.php`):
   - Displays invoice details
   - **Includes modal at bottom:** `$this->load->view('admin/invoices/invoice_send_to_client');`
   - Email button: `<a href="#" class="invoice-send-to-client">...</a>`

5. **Modal Trigger** (`main.js`):
   - Global event: `$("body").on("click", ".invoice-send-to-client", function(e) { $("#invoice_send_to_client_modal").modal("show"); });`
   - Works because modal HTML already exists in DOM

## Property Implementation (Adapted)

Since properties use **direct page navigation** instead of AJAX preview:

1. **Table Page** (`manage_properties.php`):
   - Contains `<div id="property-email-modal-wrapper"></div>` for dynamic loading
   - Email icon onclick: `send_property_email(property_id)`

2. **JS Function** (`manage_properties.php`):

   ```javascript
   function send_property_email(property_id) {
     $.get(
       admin_url + "properties/get_property_email_modal/" + property_id,
       function (response) {
         $("#property-email-modal-wrapper").html(response);
         init_selectpicker(); // Bootstrap components
         init_datepicker();
         // Initialize TinyMCE if needed
         $("#property_send_to_client_modal").modal("show");
       },
     );
   }
   ```

3. **Controller** (`Properties::get_property_email_modal`):
   - Fetches property data
   - Loads `property_send_to_client.php` view
   - Returns modal HTML

4. **Modal View** (`property_send_to_client.php`):
   - Queries leads emails: `$CI->db->distinct()->select('email')->from('tblleads')`
   - Renders Bootstrap modal with select dropdown
   - Form submits to `properties/send_to_email/{id}` via AJAX

5. **Key Difference**:
   - Invoice: Modal pre-loaded with preview
   - Property: Modal loaded on-demand via AJAX
   - Both: Use same Bootstrap modal structure and event handling

## Critical Elements

- **Modal ID:** Must be unique (`property_send_to_client_modal`)
- **Container:** Wrapper div for dynamic injection
- **Initialization:** `init_selectpicker()` required after AJAX load
- **Global Events:** Optional but helpful for consistency
- **TinyMCE:** Must be reinitialized for dynamically loaded editors
