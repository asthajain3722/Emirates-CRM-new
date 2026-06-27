<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="new_project(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('Add New Project'); ?>
                    </a>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php if (count($projects) > 0) { ?>
                            <table class="table dt-table" data-order-col="1" data-order-type="asc">
                                <thead>
                                    <th><?php echo _l('id'); ?></th>
                                    <th><?php echo _l('Name'); ?></th>
                                    <th><?php echo _l('Developer'); ?></th>
                                    <th><?php echo _l('options'); ?></th>
                                </thead>
                                <tbody>
                                    <?php foreach ($projects as $project) { ?>
                                        <tr>
                                            <td><?php echo $project['id']; ?></td>
                                            <td><a href="#"
                                                    onclick="edit_project(this,<?php echo $project['id']; ?>); return false"
                                                    data-name="<?php echo $project['name']; ?>"
                                                    data-developer="<?php echo $project['developer_id']; ?>"><?php echo $project['name']; ?></a><br />
                                                <span class="text-muted">
                                                    <?php echo _l('db_leads_table_total', total_rows(db_prefix() . 'db_leads', ['project_id' => $project['id']])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $project['developer_name'] ? $project['developer_name'] : '-'; ?></td>
                                            <td>
                                                <a href="#"
                                                    onclick="edit_project(this,<?php echo $project['id']; ?>); return false"
                                                    data-name="<?php echo $project['name']; ?>"
                                                    data-developer="<?php echo $project['developer_id']; ?>"
                                                    class="btn btn-default btn-icon"><i
                                                        class="fa-regular fa-pen-to-square"></i></a>
                                                <a href="<?php echo admin_url('db_leads/delete_project/' . $project['id']); ?>"
                                                    class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <p class="no-margin"><?php echo _l('No projects found'); ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="project" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('db_leads/project')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('Edit Project'); ?></span>
                    <span class="add-title"><?php echo _l('Add New Project'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                        <?php echo render_input('name', 'Project Name'); ?>
                        <?php 
                            echo render_select('developer_id', $developers, ['id', 'name'], 'Developer', '', [], [], 'no-mbot');
                        ?>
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
        }, manage_projects);
        $('#project').on('hidden.bs.modal', function (event) {
            $('#additional').html('');
            $('#project input[name="name"]').val('');
            $('#project select[name="developer_id"]').val('').selectpicker('refresh');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });

    function manage_projects(form) {
        var data = $(form).serialize();
        var url = form.action;
        $.post(url, data).done(function (response) {
            window.location.reload();
        });
        return false;
    }

    function new_project() {
        $('#project').modal('show');
        $('.edit-title').addClass('hide');
    }

    function edit_project(invoker, id) {
        var name = $(invoker).data('name');
        var developer = $(invoker).data('developer');
        $('#additional').append(hidden_input('id', id));
        $('#project input[name="name"]').val(name);
        $('#project select[name="developer_id"]').val(developer).selectpicker('refresh');
        $('#project').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
</body>

</html>
