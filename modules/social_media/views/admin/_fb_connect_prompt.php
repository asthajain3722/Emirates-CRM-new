<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$fb_app_id          = get_option('fb_app_id');
$fb_app_secret      = get_option('fb_app_secret');
$fb_credentials_set = !empty($fb_app_id) && !empty($fb_app_secret);
$fb_expires_at      = get_option('fb_token_expires_at');
$fb_token_expired   = !empty($fb_expires_at) && strtotime($fb_expires_at) < time();
$fb_settings_url    = admin_url('settings?group=third_party_apis');
?>
<div class="panel_s">
    <div class="panel-body text-center" style="padding:50px 30px;">
        <div style="margin-bottom:15px;">
            <img src="<?php echo base_url('assets/images/facebookIcon.png'); ?>"
                 alt="Facebook"
                 style="width:56px;height:56px;">
        </div>

        <h4 class="tw-font-semibold tw-mb-2">
            <?php echo $fb_token_expired ? 'Facebook Connection Expired' : 'Facebook Account Not Connected'; ?>
        </h4>

        <p class="text-muted" style="max-width:480px;margin:0 auto 20px;">
            <?php if ($fb_token_expired) : ?>
                Your Facebook access token has expired. Reconnect to continue managing posts and campaigns.
            <?php else : ?>
                Connect your Facebook account to manage posts, sync ad campaigns, and view performance data.
            <?php endif; ?>
        </p>

        <?php if ($fb_credentials_set) : ?>
            <button type="button" id="fb-connect-btn" class="btn btn-primary btn-lg">
                <img src="<?php echo base_url('assets/images/facebookIcon.png'); ?>"
                     alt=""
                     style="width:18px;height:18px;vertical-align:text-bottom;margin-right:6px;">
                <?php echo $fb_token_expired ? 'Reconnect Facebook' : 'Connect Facebook Account'; ?>
            </button>
        <?php else : ?>
            <a href="<?php echo $fb_settings_url; ?>" class="btn btn-primary btn-lg">
                <i class="fa fa-cog"></i> Configure Meta App in Settings
            </a>
            <p class="text-muted small" style="margin-top:12px;">
                Meta App ID and Secret must be saved in Settings before connecting.
            </p>
        <?php endif; ?>
    </div>
</div>

<?php if ($fb_credentials_set) : ?>
<script>
(function () {
    var btn = document.getElementById('fb-connect-btn');
    if (!btn) return;

    btn.addEventListener('click', function () {
        var url  = '<?php echo admin_url('social_media/fb_auth/connect'); ?>';
        var w    = 600, h = 720;
        var left = (screen.width  - w) / 2;
        var top  = (screen.height - h) / 2;
        window.open(url, 'fb_oauth', 'width=' + w + ',height=' + h + ',left=' + left + ',top=' + top);

        window.addEventListener('message', function handler(e) {
            var status = e.data && e.data.status;
            if (status !== 'success' && status !== 'error' && status !== 'cancelled') return;
            window.removeEventListener('message', handler);
            if (status === 'success') {
                window.location.reload();
            } else if (status === 'error') {
                console.error('Facebook connection error:', e);
                alert(e.data.message || 'Facebook connection failed.');
            }
        });
    });
})();
</script>
<?php endif; ?>
