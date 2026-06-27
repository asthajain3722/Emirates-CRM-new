<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2 sm:tw-mb-4">
                    <a href="#" onclick="new_message(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('new_canned_message'); ?>
                    </a>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php if (count($canned_messages) > 0) { ?>
                        <table class="table dt-table" data-order-col="1" data-order-type="asc">
                            <thead>
                                <th><?php echo _l('id'); ?></th>
                                <th><?php echo _l('template_name'); ?></th>
                                <!-- <th><?php echo _l('message'); ?></th> -->
                                <th><?php echo _l('task_public'); ?></th>
                                <?php if(is_admin()){ ?>
                                    <th><?php echo _l('created_by'); ?></th>
                                <?php } ?>
                                <th><?php echo _l('options'); ?></th>
                            </thead>
                            <tbody>
                                <?php foreach ($canned_messages as $message) { ?>
                                <tr>
                                    <td>
                                        <?php echo $message['id']; ?>
                                    </td>
                                    <td><a href="#"
                                            onclick="edit_status(this,<?php echo $message['id']; ?>);return false;"
                                            data-ispublic="<?php echo $message['is_public']; ?>"
                                            data-template="<?php echo $message['template_name']; ?>"
                                            data-message="<?php echo $message['message']; ?>"><?php echo $message['template_name']; ?></a><br />
                                    </td>
                                    <!-- <td><?php echo $message['message']; ?></td> -->
                                    <td>
                                        <?php
                                            if($message['is_public'] == 1){
                                                echo 'Yes';
                                            }
                                            else
                                            {
                                                echo 'No';
                                            }
                                        ?>
                                    </td>
                                    <?php if(is_admin()){ ?>
                                    <td>
                                        <?php echo get_staff_full_name($message['created_by']); ?>
                                    </td>
                                    <?php } ?>
                                    <td>
                                        <a href="#"
                                            onclick="edit_status(this,<?php echo $message['id']; ?>);return false;"
                                            data-ispublic="<?php echo $message['is_public']; ?>"
                                            data-template="<?php echo $message['template_name']; ?>"
                                            data-message="<?php echo $message['message']; ?>"
                                            class="btn btn-default btn-icon"><i
                                                class="fa-regular fa-pen-to-square"></i></a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <?php } else { ?>
                        <p class="no-margin"><?php echo _l('canned_messages_not_found'); ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once(APPPATH . 'views/admin/leads/message.php'); ?>
<?php init_tail(); ?>
</body>

</html>