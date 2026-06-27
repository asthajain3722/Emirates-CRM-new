<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
// Filter out admin staff from the staff list for team assignment
$non_admin_staff = array_filter($staff, function ($member) {
    return empty($member['admin']) || $member['admin'] != 1;
});
$non_admin_staff = array_values($non_admin_staff); // Re-index array
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="new_team(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('new_team'); ?>
                    </a>
                </div>
                <div class="clearfix"></div>
                <div class="leads-overview tw-mt-2 sm:tw-mt-4 tw-mb-4 sm:tw-mb-2">
                    <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                        <?php echo _l('team_call_summery'); ?>
                    </h4>
                    <div class="tw-flex tw-flex-wrap tw-flex-col md:tw-flex-row tw-w-full tw-gap-6">
                        <?php
                        foreach ($teams_summery as $summary) {
                            ?>
                            <div class="tw-border-r tw-border-solid tw-border-neutral-300 tw-flex-1 last:tw-border-r-0">
                                <div class="tw-flex tw-items-center tw-mb-2">
                                    <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                        <!-- <?php echo $summary['t_calls']; ?> -->
                                        <?php echo $summary['team_members_count']; ?>
                                    </span>
                                    <span style="color:<?php echo $summary['color']; ?>">
                                        <?php echo $summary['team_name']; ?>
                                    </span>
                                </div>
                                <!-- <div class="tw-text-sm tw-text-neutral-600">
                                    <i class="fa fa-users tw-mr-1"></i>
                                    <?php echo $summary['team_members_count']; ?>
                                    <?php echo $summary['team_members_count'] == 1 ? 'Member' : 'Members'; ?>
                                </div> -->
                            </div>
                            <?php
                        } ?>
                    </div>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php if (count($teams) > 0) { ?>
                            <table class="table dt-table" data-order-col="1" data-order-type="asc">
                                <thead>
                                    <th><?php echo _l('id'); ?></th>
                                    <th><?php echo _l('team_name'); ?></th>
                                    <th><?php echo _l('team_manager'); ?></th>
                                    <th><?php echo _l('team_members'); ?></th>
                                    <th><?php echo _l('options'); ?></th>
                                </thead>
                                <tbody>
                                    <?php foreach ($teams as $team) { ?>
                                        <tr>
                                            <td><?php echo $team['team_id']; ?></td>
                                            <td>
                                                <a href="#"
                                                    onclick="edit_team(this,<?php echo $team['team_id']; ?>); return false"
                                                    data-name="<?php echo $team['team_name']; ?>"
                                                    data-manager="<?php echo $team['team_manager']; ?>"
                                                    data-members="<?php echo $team['team_members']; ?>"
                                                    data-color="<?php echo $team['color']; ?>">
                                                    <?php echo $team['team_name']; ?>
                                                </a>
                                            </td>
                                            <td>
                                                <?php echo $staff_name[$team['team_manager']]; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $team_me = explode(',', $team['team_members']);
                                                foreach ($team_me as $t) {
                                                    echo $staff_name[$t] . ',  ';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="#"
                                                    onclick="edit_team(this,<?php echo $team['team_id']; ?>); return false"
                                                    data-name="<?php echo $team['team_name']; ?>"
                                                    data-manager="<?php echo $team['team_manager']; ?>"
                                                    data-members="<?php echo $team['team_members']; ?>"
                                                    data-color="<?php echo $team['color']; ?>"
                                                    class="btn btn-default btn-icon"><i
                                                        class="fa-regular fa-pen-to-square"></i></a>
                                                <a href="<?php echo admin_url('teams/delete_team/' . $team['team_id']); ?>"
                                                    class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <p class="no-margin"><?php echo _l('teams_not_found'); ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="team_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('teams/team')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('edit_team'); ?></span>
                    <span class="add-title"><?php echo _l('new_team'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                        <?php echo render_input('name', 'team_add_edit_name'); ?>
                    </div>
                    <div class="col-md-12">
                        <?php
                        echo render_select('team_manager', $non_admin_staff, ['staffid', ['firstname', 'lastname']], 'team_add_edit_manager', '', ['data-width' => '100%', 'data-none-selected-text' => _l('team_add_edit_manager')], [], '');
                        ?>

                    </div>
                    <div class="col-md-12">
                        <?php
                        echo render_select('team_members[]', $non_admin_staff, ['staffid', ['firstname', 'lastname']], 'team_add_edit_members', '', ['multiple' => true, 'data-actions-box' => true], [], '', '', false);
                        ?>
                    </div>
                    <div class="col-md-12">
                        <?php echo render_color_picker('color', _l('leads_status_color')); ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
            </div>
        </div>
        <!-- /.modal-content -->
        <?php echo form_close(); ?>
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<?php init_tail(); ?>
<script>
    $(function () {
        appValidateForm($('form'), {
            name: 'required',
            team_manager: 'required',
            'team_members[]': 'required',
            color: 'required'
        });
        $('#team_modal').on('hidden.bs.modal', function (event) {
            $('#additional').html('');
            $('#team_modal input[name="name"]').val('');
            $('#team_modal #team_manager').selectpicker('val', '');
            $('#team_modal #team_members').selectpicker('val', '');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });

    function new_team() {
        $('#team_modal').modal('show');
        $('.edit-title').addClass('hide');
    }

    function edit_team(invoker, id) {
        var name = $(invoker).data('name');
        var manager = $(invoker).data('manager');
        var members = $(invoker).data('members');
        // var members_array = members.split(",");
        var _mstring = members.toString();;
        var _index = _mstring.search(",");
        if (_index > 0) {
            var members_array = members.split(",");
        }
        else {
            var members_array = members;
        }
        $('#additional').append(hidden_input('id', id));
        $('#additional').append(hidden_input('old_manager', manager));
        $('#team_modal input[name="name"]').val(name);
        $('#team_modal #team_manager').selectpicker('val', manager);
        $('#team_modal #team_members').selectpicker('val', members_array);
        $('#team_modal .colorpicker-input').colorpicker('setValue', $(invoker).data('color'));
        $('#team_modal').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
</body>

</html>