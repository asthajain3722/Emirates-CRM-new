<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
$crm_fields = [
    'source'               => 'source (Mandatory)',
    'status'               => 'status (Mandatory)',
    'name'                 => 'name (Mandatory)',
    'assigned'             => 'assigned',
    'client_id'            => 'client_id',
    'tags'                 => 'tags',
    'contact'              => 'contact',
    'title'                => 'title',
    'email'                => 'email',
    'website'              => 'website',
    'phonenumber'          => 'phonenumber',
    'company'              => 'company',
    'address'              => 'address',
    'city'                 => 'city',
    'state'                => 'state',
    'country'              => 'country',
    'default_language'     => 'default_language',
    'description'          => 'description',
    'custom_contact_date'  => 'custom_contact_date',
    'contacted_today'      => 'contacted_today',
    'is_public'            => 'is_public',
];
$saved_templates = get_option('webhook_templates');
$saved_templates = $saved_templates ? json_decode($saved_templates, true) : [];
if (!is_array($saved_templates)) $saved_templates = [];
?>
<div id="wrapper">
   <div class="content">
      <div class="row">
         <div class="col-md-9">

            <!-- Incoming Webhook URL -->
            <div class="panel_s">
               <div class="panel-body">
                  <h4 class="no-margin" style="margin-bottom:15px;">Webhook Configuration</h4>
                  <hr class="hr-panel-heading" />
                  <div class="form-group">
                     <label class="control-label">Incoming Webhook URL</label>
                     <p class="text-muted" style="margin-bottom:5px;">Share this URL with your Elementor site. POST data sent here will be processed and forwarded to your CRM.</p>
                     <div class="input-group">
                        <input type="text" class="form-control" id="webhook_incoming_url" value="<?php echo site_url('webhook/webhook_leads'); ?>" readonly />
                        <span class="input-group-btn">
                           <button class="btn btn-default" type="button" id="btn_copy_url"><i class="fa fa-copy"></i> Copy</button>
                        </span>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Form Templates -->
            <div id="templates_container">
               <?php if (!empty($saved_templates)): ?>
                  <?php $_tpl_i = 0; foreach ($saved_templates as $key => $tpl): ?>
                  <?php
                     $tpl_form_name   = isset($tpl['form_name']) ? $tpl['form_name'] : (is_string($key) ? $key : '');
                     $tpl_form_source = isset($tpl['form_source']) ? $tpl['form_source'] : '';
                     $tpl_site_url    = isset($tpl['site_url']) ? $tpl['site_url'] : '';
                  ?>
                  <div class="panel_s template-block" data-index="<?php echo $_tpl_i; ?>">
                     <div class="panel-body">
                        <div class="pull-right">
                           <button type="button" class="btn btn-danger btn-xs btn-remove-template"><i class="fa fa-trash"></i> Remove Template</button>
                        </div>
                        <h4 class="no-margin" style="margin-bottom:15px;">Form Template</h4>
                        <hr class="hr-panel-heading" />

                        <div class="form-group">
                           <label class="control-label">Form Name</label>
                           <p class="text-muted" style="margin-bottom:4px;">The form name as set in the originating form — used to match this template to incoming submissions.</p>
                           <input type="text" class="form-control tpl-form-id" value="<?php echo htmlspecialchars($tpl_form_name); ?>" placeholder="e.g. Contact Form" />
                        </div>

                        <div class="form-group">
                           <label class="control-label">Form Source <small class="text-muted">(optional)</small></label>
                           <p class="text-muted" style="margin-bottom:4px;">If set, only submissions from this WordPress form plugin will match this template. Leave blank to match any plugin.</p>
                           <select class="form-control tpl-form-source">
                              <option value="">-- Select --</option>
                              <option value="elementor-forms" <?php echo $tpl_form_source === 'elementor-forms' ? 'selected' : ''; ?>>Elementor Forms</option>
                              <option value="ninja-forms" <?php echo $tpl_form_source === 'ninja-forms' ? 'selected' : ''; ?>>Ninja Forms</option>
                              <option value="wpforms" <?php echo $tpl_form_source === 'wpforms' ? 'selected' : ''; ?>>WPForms</option>
                              <option value="contact-form-7" <?php echo $tpl_form_source === 'contact-form-7' ? 'selected' : ''; ?>>Contact Form 7</option>
                           </select>
                        </div>

                        <div class="form-group">
                           <label class="control-label">Site URL <small class="text-muted">(optional)</small></label>
                           <p class="text-muted" style="margin-bottom:4px;">If set, only submissions from this WordPress site URL will match this template. Leave blank to match any site.</p>
                           <input type="text" class="form-control tpl-site-url" value="<?php echo htmlspecialchars($tpl_site_url); ?>" placeholder="https://example.com" />
                        </div>

                        <hr class="hr-panel-heading" />
                        <div class="row" style="margin-bottom:6px;">
                           <div class="col-md-5"><strong>CRM Lead Field</strong></div>
                           <div class="col-md-6"><strong>Form Field</strong> <span class="text-muted" style="font-weight:normal;">Use <code>{{field_name}}</code> placeholders</span></div>
                           <div class="col-md-1"></div>
                        </div>
                        <div class="mapping-rows">
                           <?php if (!empty($tpl['mappings']) && is_array($tpl['mappings'])): ?>
                              <?php foreach ($tpl['mappings'] as $mapping): ?>
                              <?php // rows rendered by JS addMappingRow() below ?>
                              <?php endforeach; ?>
                           <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-default btn-xs btn-add-mapping"><i class="fa fa-plus"></i> Add Field Mapping</button>
                     </div>
                  </div>
                  <?php $_tpl_i++; endforeach; ?>
               <?php endif; ?>
            </div>

            <!-- Add Template + Save -->
            <div style="margin-bottom:20px;">
               <button type="button" class="btn btn-default" id="btn_add_template"><i class="fa fa-plus"></i> Add Form Template</button>
               <button type="button" class="btn btn-info pull-right" id="btn_save_templates"><i class="fa fa-save"></i> Save Templates</button>
               <div class="clearfix"></div>
            </div>

         </div>
      </div>
   </div>
</div>

<!-- Hidden template for new template blocks -->
<script type="text/html" id="tpl-template-block">
<div class="panel_s template-block">
   <div class="panel-body">
      <div class="pull-right">
         <button type="button" class="btn btn-danger btn-xs btn-remove-template"><i class="fa fa-trash"></i> Remove Template</button>
      </div>
      <h4 class="no-margin" style="margin-bottom:15px;">Form Template</h4>
      <hr class="hr-panel-heading" />

      <div class="form-group">
         <label class="control-label">Form Name</label>
         <p class="text-muted" style="margin-bottom:4px;">The form name as set in the originating form — used to match this template to incoming submissions.</p>
         <input type="text" class="form-control tpl-form-id" placeholder="e.g. Contact Form" />
      </div>

      <div class="form-group">
         <label class="control-label">Form Source</label>
         <p class="text-muted" style="margin-bottom:4px;">Which WordPress form plugin this template is for.</p>
         <select class="form-control tpl-form-source">
            <option value="">-- Select --</option>
            <option value="elementor-forms">Elementor Forms</option>
            <option value="ninja-forms">Ninja Forms</option>
            <option value="wpforms">WPForms</option>
            <option value="contact-form-7">Contact Form 7</option>
         </select>
      </div>

      <div class="form-group">
         <label class="control-label">Site URL</label>
         <p class="text-muted" style="margin-bottom:4px;">The WordPress site URL submitting to this template (e.g. https://example.com).</p>
         <input type="text" class="form-control tpl-site-url" placeholder="https://example.com" />
      </div>

      <hr class="hr-panel-heading" />
      <div class="row" style="margin-bottom:6px;">
         <div class="col-md-5"><strong>CRM Lead Field</strong></div>
         <div class="col-md-6"><strong>Form Field</strong> <span class="text-muted" style="font-weight:normal;">Use <code>{{field_name}}</code> placeholders</span></div>
         <div class="col-md-1"></div>
      </div>
      <div class="mapping-rows"></div>
      <button type="button" class="btn btn-default btn-xs btn-add-mapping"><i class="fa fa-plus"></i> Add Field Mapping</button>
   </div>
</div>
</script>

<!-- CRM field options injected as JS variable -->
<script>
var crmFieldOptions = <?php echo json_encode($crm_fields); ?>;
</script>

<?php init_tail(); ?>
<script>
$(function(){

   // Copy URL
   $('#btn_copy_url').on('click', function(){
      var urlInput = document.getElementById('webhook_incoming_url');
      urlInput.select();
      urlInput.setSelectionRange(0, 99999);
      document.execCommand('copy');
      alert_float('success', 'URL copied to clipboard');
   });

   // Build <select> options HTML for CRM fields
   function buildCrmOptions(selectedVal) {
      var html = '';
      $.each(crmFieldOptions, function(k, label) {
         html += '<option value="' + k + '"' + (k === selectedVal ? ' selected' : '') + '>' + label + '</option>';
      });
      return html;
   }

   // Create a mapping row using plain <select> (no selectpicker — avoids val() issues)
   function makeMappingRow(crmVal, elementorVal) {
      crmVal = crmVal || '';
      elementorVal = elementorVal || '';
      var $row = $('<div class="row mapping-row" style="margin-bottom:8px;"></div>');
      $row.append('<div class="col-md-5"><select class="form-control mapping-crm-field">' + buildCrmOptions(crmVal) + '</select></div>');
      $row.append('<div class="col-md-6"><input type="text" class="form-control mapping-elementor-field" value="' + $('<div>').text(elementorVal).html() + '" placeholder="e.g. {{email}} or static value" /></div>');
      $row.append('<div class="col-md-1"><button type="button" class="btn btn-danger btn-xs btn-remove-mapping" style="margin-top:5px;"><i class="fa fa-minus"></i></button></div>');
      return $row;
   }

   // Populate saved templates' mapping rows on page load
   <?php if (!empty($saved_templates)): ?>
   <?php $_jsi = 0; foreach ($saved_templates as $tpl): ?>
   <?php if (!empty($tpl['mappings'])): ?>
   (function(){
      var $block = $('.template-block[data-index="<?php echo $_jsi; ?>"]');
      var mappings = <?php echo json_encode($tpl['mappings']); ?>;
      $.each(mappings, function(i, m) {
         $block.find('.mapping-rows').append(makeMappingRow(m.crm_field, m.elementor_field));
      });
   })();
   <?php endif; ?>
   <?php $_jsi++; endforeach; ?>
   <?php endif; ?>

   // Add new template block, seeded with the three mandatory CRM field rows
   $('#btn_add_template').on('click', function(){
      var $new = $($('#tpl-template-block').html());
      var $rows = $new.find('.mapping-rows');
      $rows.append(makeMappingRow('name', ''));
      $rows.append(makeMappingRow('source', ''));
      $rows.append(makeMappingRow('status', ''));
      $('#templates_container').append($new);
   });

   // Remove template block
   $(document).on('click', '.btn-remove-template', function(){
      $(this).closest('.template-block').remove();
   });

   // Add mapping row
   $(document).on('click', '.btn-add-mapping', function(){
      $(this).closest('.template-block').find('.mapping-rows').append(makeMappingRow());
   });

   // Remove mapping row
   $(document).on('click', '.btn-remove-mapping', function(){
      $(this).closest('.mapping-row').remove();
   });

   // Save all templates
   $('#btn_save_templates').on('click', function(){
      var btn = $(this);
      var templates = [];
      var valid = true;

      $('.template-block').each(function(){
         var $block = $(this);
         var form_name   = $block.find('.tpl-form-id').val().trim();
         var form_source = $block.find('.tpl-form-source').val();
         var site_url    = $block.find('.tpl-site-url').val().trim().replace(/\/+$/, '');

         if (!form_name) {
            alert_float('danger', 'Each template must have a Form Name.');
            valid = false;
            return false;
         }

         var mappings = [];
         $block.find('.mapping-row').each(function(){
            var crm_field       = $(this).find('.mapping-crm-field').val();
            var elementor_field = $(this).find('.mapping-elementor-field').val().trim();
            if (crm_field && elementor_field !== '') {
               mappings.push({ crm_field: crm_field, elementor_field: elementor_field });
            }
         });

         templates.push({
            form_name:   form_name,
            form_source: form_source,
            site_url:    site_url,
            mappings:    mappings
         });
      });

      if (!valid) return;

      btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
      console.log(JSON.stringify(templates))
      $.ajax({
         url: admin_url + 'leadWebhook/save_templates',
         type: 'POST',
         data: {
            <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>',
            templates: JSON.stringify(templates)
         },
         dataType: 'json',
         success: function(resp){
            btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save Templates');
            if (resp.success) {
               alert_float('success', 'Templates saved successfully.');
            } else {
               alert_float('danger', resp.message || 'Failed to save.');
            }
         },
         error: function(){
            btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save Templates');
            alert_float('danger', 'An error occurred while saving.');
         }
      });
   });

});
</script>
