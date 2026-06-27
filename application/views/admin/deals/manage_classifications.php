<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="new_classification(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        New Deal Classification
                    </a>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php if (count($classifications) > 0) { ?>
                            <table class="table dt-table" data-order-col="1" data-order-type="asc">
                                <thead>
                                    <th>
                                        <?php echo _l('id'); ?>
                                    </th>
                                    <th>Classification Name</th>
                                    <th>
                                        <?php echo _l('options'); ?>
                                    </th>
                                </thead>
                                <tbody>
                                    <?php foreach ($classifications as $classification) { ?>
                                        <tr>
                                            <td>
                                                <?php echo $classification['id']; ?>
                                            </td>
                                            <td><a href="#"
                                                    onclick="edit_classification(this,<?php echo $classification['id']; ?>); return false"
                                                    data-name="<?php echo $classification['name']; ?>">
                                                    <?php echo $classification['name']; ?>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="#"
                                                    onclick="edit_classification(this,<?php echo $classification['id']; ?>); return false"
                                                    data-name="<?php echo $classification['name']; ?>"
                                                    class="btn btn-default btn-icon"><i
                                                        class="fa-regular fa-pen-to-square"></i></a>
                                                <a href="<?php echo admin_url('deals/delete_classification/' . $classification['id']); ?>"
                                                    class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <p class="no-margin">No deal classifications found.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="classification" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('deals/classification')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title">Edit Classification</span>
                    <span class="add-title">New Deal Classification</span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                        <?php echo render_input('name', 'Name'); ?>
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
        appValidateForm($('form'), { name: 'required' }, manage_deals_classifications);
        $('#classification').on('hidden.bs.modal', function (event) {
            $('#additional').html('');
            $('#classification input[name="name"]').val('');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });
    function manage_deals_classifications(form) {
        var data = $(form).serialize();
        var url = form.action;
        $.post(url, data).done(function (response) { window.location.reload(); });
        return false;
    }
    function new_classification() {
        $('#classification').modal('show');
        $('.edit-title').addClass('hide');
    }
    function edit_classification(invoker, id) {
        $('#additional').append(hidden_input('id', id));
        $('#classification input[name="name"]').val($(invoker).data('name'));
        $('#classification').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
</body>

</html>