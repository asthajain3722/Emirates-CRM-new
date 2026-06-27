<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget" id="widget-<?php echo create_widget_id(); ?>" data-name="Database Overview">
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix"></div>

            <div class="panel_s counter_chart">
                <div class="panel-body p" style="height:auto; min-height:463px;">
                    <div class="widget-dragger"></div>
                    <p class="tw-font-medium tw-flex tw-items-center tw-mb-0 tw-space-x-1.5 rtl:tw-space-x-reverse">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="tw-w-6 tw-h-6 tw-text-neutral-500">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" fill="none" />
                            <circle cx="12" cy="9" r="2" stroke="currentColor" stroke-width="1.5" fill="none" />
                            <path d="M9 16c0-1.5 1.5-2 3-2s3 .5 3 2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="tw-text-neutral-700">Database Overview</span>
                    </p>
                    <hr class="-tw-mx-3 tw-mt-3 tw-mb-6">
                    <div class="row">
                        <?php
                        $card_classes = ['coi_s', 'am_s', 'hm_s', 'sv_s', 'sfv_s', 'ssv_s', 'hmm_s'];
                        $class_index = 0;
                        foreach ($db_leads_contact_counts as $status):
                            $card_class = $card_classes[$class_index % count($card_classes)];
                            $class_index++;
                            ?>
                            <a target="_blank" href="<?php echo admin_url('db_leads?status=' . $status['id']); ?>">
                                <div class="card <?php echo $card_class; ?>">
                                    <h1>
                                        <?php echo $status['count']; ?>
                                    </h1>
                                    <p>
                                        <?php echo htmlspecialchars($status['name']); ?>
                                    </p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>