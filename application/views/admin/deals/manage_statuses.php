<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="new_status(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        New Deal Status
                    </a>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php if (count($statuses) > 0) { ?>
                            <table class="table dt-table" data-order-col="1" data-order-type="asc">
                                <thead>
                                    <th>
                                        <?php echo _l('id'); ?>
                                    </th>
                                    <th>Status Name</th>
                                    <th>Color</th>
                                    <th>Order</th>
                                    <th>
                                        <?php echo _l('options'); ?>
                                    </th>
                                </thead>
                                <tbody>
                                    <?php foreach ($statuses as $status) { ?>
                                        <tr>
                                            <td>
                                                <?php echo $status['id']; ?>
                                            </td>
                                            <td><a href="#"
                                                    onclick="edit_status(this,<?php echo $status['id']; ?>);return false;"
                                                    data-color="<?php echo $status['color']; ?>"
                                                    data-name="<?php echo $status['name']; ?>"
                                                    data-order="<?php echo $status['statusorder']; ?>">
                                                    <?php echo $status['name']; ?>
                                                </a>
                                            </td>
                                            <td><span
                                                    style="display:inline-block;width:20px;height:20px;background:<?php echo $status['color']; ?>;border-radius:3px;"></span>
                                            </td>
                                            <td>
                                                <?php echo $status['statusorder']; ?>
                                            </td>
                                            <td>
                                                <a href="#"
                                                    onclick="edit_status(this,<?php echo $status['id']; ?>);return false;"
                                                    data-color="<?php echo $status['color']; ?>"
                                                    data-name="<?php echo $status['name']; ?>"
                                                    data-order="<?php echo $status['statusorder']; ?>"
                                                    class="btn btn-default btn-icon"><i
                                                        class="fa-regular fa-pen-to-square"></i></a>
                                                <?php if ($status['isdefault'] == 0) { ?>
                                                    <a href="<?php echo admin_url('deals/delete_status/' . $status['id']); ?>"
                                                        class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <p class="no-margin">No deal statuses found.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="status" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('deals/status'), ['id' => 'deals-status-form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title">Edit Status</span>
                    <span class="add-title">New Deal Status</span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                        <?php echo render_input('name', 'Name'); ?>
                        <?php echo render_color_picker('color', 'Color'); ?>
                        <?php echo render_input('statusorder', 'Order', '', 'number'); ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    <?php echo _l('close'); ?>
                </button>
                <button type="submit" class="btn btn-primary">
                    <?php echo _l('submit'); ?>
                </button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>
<?php init_tail(); ?>
<script>
    $(function () {
        appValidateForm($('#deals-status-form'), {
            name: 'required'
        }, manage_deals_statuses);
        $('#status').on('hidden.bs.modal', function (event) {
            $('#additional').html('');
            $('#status input[name="name"]').val('');
            $('#status input[name="color"]').val('');
            $('#status input[name="statusorder"]').val('');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });
    function manage_deals_statuses(form) {
        var data = $(form).serialize();
        var url = form.action;
        $.post(url, data).done(function (response) {
            window.location.reload();
        });
        return false;
    }
    function new_status() {
        $('#status').modal('show');
        $('.edit-title').addClass('hide');
    }
    function edit_status(invoker, id) {
        $('#additional').append(hidden_input('id', id));
        $('#status input[name="name"]').val($(invoker).data('name'));
        $('#status .colorpicker-input').colorpicker('setValue', $(invoker).data('color'));
        $('#status input[name="statusorder"]').val($(invoker).data('order'));
        $('#status').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
</body>

</html>