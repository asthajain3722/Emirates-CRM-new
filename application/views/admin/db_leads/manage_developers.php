<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="new_developer(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('Add New Developer'); ?>
                    </a>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php if (count($developers) > 0) { ?>
                            <table class="table dt-table" data-order-col="1" data-order-type="asc">
                                <thead>
                                    <th><?php echo _l('id'); ?></th>
                                    <th><?php echo _l('Name'); ?></th>
                                    <th><?php echo _l('options'); ?></th>
                                </thead>
                                <tbody>
                                    <?php foreach ($developers as $developer) { ?>
                                        <tr>
                                            <td><?php echo $developer['id']; ?></td>
                                            <td><a href="#"
                                                    onclick="edit_developer(this,<?php echo $developer['id']; ?>); return false"
                                                    data-name="<?php echo $developer['name']; ?>"><?php echo $developer['name']; ?></a><br />
                                                <span class="text-muted">
                                                    <?php echo _l('db_leads_table_total', total_rows(db_prefix() . 'db_leads', ['developer_id' => $developer['id']])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="#"
                                                    onclick="edit_developer(this,<?php echo $developer['id']; ?>); return false"
                                                    data-name="<?php echo $developer['name']; ?>"
                                                    class="btn btn-default btn-icon"><i
                                                        class="fa-regular fa-pen-to-square"></i></a>
                                                <a href="<?php echo admin_url('db_leads/delete_developer/' . $developer['id']); ?>"
                                                    class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <p class="no-margin"><?php echo _l('No developers found'); ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="developer" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('db_leads/developer')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('Edit Developer'); ?></span>
                    <span class="add-title"><?php echo _l('Add New Developer'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                        <?php echo render_input('name', 'Developer Name'); ?>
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
    $(function () {
        appValidateForm($('form'), {
            name: 'required'
        }, manage_developers);
        $('#developer').on('hidden.bs.modal', function (event) {
            $('#additional').html('');
            $('#developer input[name="name"]').val('');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });

    function manage_developers(form) {
        var data = $(form).serialize();
        var url = form.action;
        $.post(url, data).done(function (response) {
            window.location.reload();
        });
        return false;
    }

    function new_developer() {
        $('#developer').modal('show');
        $('.edit-title').addClass('hide');
    }

    function edit_developer(invoker, id) {
        var name = $(invoker).data('name');
        $('#additional').append(hidden_input('id', id));
        $('#developer input[name="name"]').val(name);
        $('#developer').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
</body>

</html>
