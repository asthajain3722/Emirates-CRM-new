<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<ul class="nav navbar-pills navbar-pills-flat nav-tabs nav-stacked customer-tabs" role="tablist">
    <li class="active">
        <a data-group="profile" href="<?php echo admin_url('deals/deal/' . $deal->id); ?>">
            <i class="fa fa-user menu-icon" aria-hidden="true"></i>
            <?php echo _l('profile'); ?>
        </a>
    </li>
</ul>