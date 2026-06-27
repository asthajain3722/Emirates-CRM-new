<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="new_source(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        New Deal Source
                    </a>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php if (count($sources) > 0) { ?>
                            <table class="table dt-table" data-order-col="1" data-order-type="asc">
                                <thead>
                                    <th>
                                        <?php echo _l('id'); ?>
                                    </th>
                                    <th>Source Name</th>
                                    <th>
                                        <?php echo _l('options'); ?>
                                    </th>
                                </thead>
                                <tbody>
                                    <?php foreach ($sources as $source) { ?>
                                        <tr>
                                            <td>
                                                <?php echo $source['id']; ?>
                                            </td>
                                            <td><a href="#"
                                                    onclick="edit_source(this,<?php echo $source['id']; ?>); return false"
                                                    data-name="<?php echo $source['name']; ?>">
                                                    <?php echo $source['name']; ?>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="#"
                                                    onclick="edit_source(this,<?php echo $source['id']; ?>); return false"
                                                    data-name="<?php echo $source['name']; ?>"
                                                    class="btn btn-default btn-icon"><i
                                                        class="fa-regular fa-pen-to-square"></i></a>
                                                <a href="<?php echo admin_url('deals/delete_source/' . $source['id']); ?>"
                                                    class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <p class="no-margin">No deal sources found.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="source" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('deals/source')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title">Edit Source</span>
                    <span class="add-title">New Deal Source</span>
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
        appValidateForm($('form'), { name: 'required' }, manage_deals_sources);
        $('#source').on('hidden.bs.modal', function (event) {
            $('#additional').html('');
            $('#source input[name="name"]').val('');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });
    function manage_deals_sources(form) {
        var data = $(form).serialize();
        var url = form.action;
        $.post(url, data).done(function (response) { window.location.reload(); });
        return false;
    }
    function new_source() {
        $('#source').modal('show');
        $('.edit-title').addClass('hide');
    }
    function edit_source(invoker, id) {
        $('#additional').append(hidden_input('id', id));
        $('#source input[name="name"]').val($(invoker).data('name'));
        $('#source').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
</body>

</html>