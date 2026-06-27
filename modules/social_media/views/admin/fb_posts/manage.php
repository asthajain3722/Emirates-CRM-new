<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php
$fb_token        = get_option('fb_access_token');
$fb_expires_at   = get_option('fb_token_expires_at');
$fb_is_connected = !empty($fb_token) && (empty($fb_expires_at) || strtotime($fb_expires_at) >= time());
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <?php if (!$fb_is_connected) : ?>
                    <?php $this->load->view('admin/_fb_connect_prompt'); ?>
                <?php else : ?>

                <div class="tw-flex tw-justify-between tw-items-center tw-mb-3">
                    <div class="tw-flex tw-items-center tw-gap-2">
                        <?php if (has_permission('social_media_post', '', 'create')) { ?>
                            <a href="<?php echo admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts/create'); ?>"
                               class="btn btn-primary"
                               id="create_post_btn"
                               style="display:none;">
                                <i class="fa fa-plus"></i> Create Post
                            </a>
                        <?php } ?>
                    </div>

                    <select id="page_filter" class="form-control" style="width:280px;display:none;">
                    </select>
                </div>

                <div id="pages_empty" class="panel_s" style="display:none;">
                    <div class="panel-body text-center" style="padding:40px;">
                        <i class="fa fa-info-circle" style="font-size:36px;color:#888;margin-bottom:12px;"></i>
                        <h5 id="pages_empty_msg" class="text-muted">No Facebook Pages found for the connected account.</h5>
                    </div>
                </div>

                <div id="fb_posts_panel" class="panel_s" style="display:none;">
                    <div class="panel-body">
                        <table class="table" id="fbPostsTable" style="width:100%;">
                            <thead>
                                <tr>
                                    <th width="80">Image</th>
                                    <th>Message</th>
                                    <th width="120">Facebook Status</th>
                                    <th width="120">Instagram Status</th>
                                    <th width="160">Date Added</th>
                                    <th width="80">Edit</th>
                                    <th width="80">Delete</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>

<script>
var FB_POSTS_BASE = '<?php echo SOCIAL_MEDIA_MODULE_NAME; ?>/fb_posts/';
var FB_PAGES_URL  = '<?php echo admin_url('social_media/fb_auth/pages'); ?>';
var currentPageId = '';
var fbPostsTable;

function loadPostsTable() {
    var url = admin_url + FB_POSTS_BASE + 'get_posts_table?page_id=' + encodeURIComponent(currentPageId);

    if ($.fn.DataTable.isDataTable('#fbPostsTable')) {
        fbPostsTable.ajax.url(url).load();
        return;
    }

    fbPostsTable = $('#fbPostsTable').DataTable({
        ajax:         { url: url, type: 'GET' },
        order:        [[4, 'desc']],
        responsive:   true,
        autoWidth:    false,
        pageLength:   10,
        lengthChange: false,
        processing:   false,
        deferRender:  false,
        language:     {
            emptyTable:  'No posts yet for this Facebook page.',
            zeroRecords: 'No posts found.',
            processing:  ''
        },
        columnDefs:   [
            { targets: [0, 5, 6], orderable: false }
        ],
        initComplete: function () {
            $(this).closest('.table-loading').removeClass('table-loading');
        }
    });
}

function bootPages() {
    $.ajax({
        url:        FB_PAGES_URL,
        method:     'GET',
        dataType:   'json',
        xhrFields:  { withCredentials: true }
    }).done(function(data){
        if (!data || data.status !== 'success') {
            $('#pages_empty_msg').text(data && data.message ? data.message : 'Failed to load Facebook Pages.');
            $('#pages_empty').show();
            return;
        }

        var pages = data.pages || [];
        if (pages.length === 0) {
            $('#pages_empty_msg').text('No Facebook Pages found for the connected account.');
            $('#pages_empty').show();
            return;
        }

        var $sel = $('#page_filter');
        pages.forEach(function(p){
            $sel.append('<option value="' + p.id + '">' + p.name + '</option>');
        });

        currentPageId = $sel.val();
        $sel.show();
        $('#create_post_btn').show();
        $('#fb_posts_panel').show();

        loadPostsTable();

        $sel.on('change', function(){
            currentPageId = $(this).val();
            loadPostsTable();
        });
    }).fail(function(){
        $('#pages_empty_msg').text('Failed to load Facebook Pages.');
        $('#pages_empty').show();
    });
}

$(function(){
    if (!document.getElementById('page_filter')) return;
    bootPages();
});
</script>
