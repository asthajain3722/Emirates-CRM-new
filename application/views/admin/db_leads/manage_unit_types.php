<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="new_unit_type(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('add_new', _l('db_lead_unit_type')); ?>
                    </a>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php if (count($unit_types) > 0) { ?>
                            <table class="table dt-table" data-order-col="1" data-order-type="asc">
                                <thead>
                                    <th><?php echo _l('id'); ?></th>
                                    <th><?php echo _l('name'); ?></th>
                                    <th><?php echo _l('options'); ?></th>
                                </thead>
                                <tbody>
                                    <?php foreach ($unit_types as $unit_type) { ?>
                                        <tr>
                                            <td><?php echo $unit_type['id']; ?></td>
                                            <td><a href="#"
                                                    onclick="edit_unit_type(this,<?php echo $unit_type['id']; ?>); return false"
                                                    data-name="<?php echo $unit_type['name']; ?>"><?php echo $unit_type['name']; ?></a><br />
                                                <span class="text-muted">
                                                    <?php echo _l('db_leads_table_total', total_rows(db_prefix() . 'db_leads', ['unit_type' => $unit_type['name']])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="#"
                                                    onclick="edit_unit_type(this,<?php echo $unit_type['id']; ?>); return false"
                                                    data-name="<?php echo $unit_type['name']; ?>"
                                                    class="btn btn-default btn-icon"><i
                                                        class="fa-regular fa-pen-to-square"></i></a>
                                                <a href="<?php echo admin_url('db_leads/delete_unit_type/' . $unit_type['id']); ?>"
                                                    class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <p class="no-margin">No unit types found</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="unit_type" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('db_leads/unit_type')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('edit', _l('db_lead_unit_type')); ?></span>
                    <span class="add-title"><?php echo _l('add_new', _l('db_lead_unit_type')); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <?php echo render_input('name', 'name'); ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>
<?php init_tail(); ?>
<script>
    function new_unit_type() {
        $('#unit_type').modal('show');
        $('.add-title').removeClass('hide');
        $('.edit-title').addClass('hide');
        $('#unit_type input[name="name"]').val('');
    }

    function edit_unit_type(invoker, id) {
        var name = $(invoker).data('name');
        $('#unit_type input[name="id"]').remove();
        $('#unit_type').modal('show');
        $('.add-title').addClass('hide');
        $('.edit-title').removeClass('hide');
        $('#unit_type input[name="name"]').val(name);
        $('#unit_type').prepend('<input type="hidden" name="id" value="' + id + '">');
    }

    function manage_unit_types(form) {
        var data = $(form).serialize();
        var url = form.action;
        $.post(url, data).done(function (response) {
            response = JSON.parse(response);
            if (response.success == true) {
                if ($('body').hasClass('dynamic-create-groups') && typeof (response.id) != 'undefined') {
                    var groups = $('select[name="unit_type"]');
                    groups.find('option:first').after('<option value="' + response.id + '">' + $('input[name="name"]').val() + '</option>');
                    groups.selectpicker('refresh');
                }
                alert_float('success', response.message);
            }
            $('#unit_type').modal('hide');
            window.location.reload();
        });
        return false;
    }

    $('#unit_type').on('show.bs.modal', function () {
        appValidateForm($('#unit_type form'), {
            name: 'required'
        }, manage_unit_types);
    });
</script>
</body>
</html>
