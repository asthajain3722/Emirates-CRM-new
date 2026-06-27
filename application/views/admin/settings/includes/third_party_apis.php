<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php echo form_hidden('settings[_third_party_apis_settings]', 'true'); ?>

<?php
/**
 * Render an enable/disable toggle for a settings key.
 * A hidden input with value=0 is rendered first so that unchecking sends 0.
 */
function _api_toggle($enabled_key)
{
    $enabled = get_option($enabled_key);
    $uid = 'toggle_' . $enabled_key;
    // Hidden 0 ensures unchecked state posts 0 through the settings model
    echo '<input type="hidden" name="settings[' . $enabled_key . ']" value="0">';
    echo '<div class="onoffswitch">';
    echo '<input type="checkbox" name="settings[' . $enabled_key . ']" class="onoffswitch-checkbox" id="' . $uid . '" value="1" ' . ($enabled == '1' ? 'checked' : '') . '>';
    echo '<label class="onoffswitch-label" for="' . $uid . '"></label>';
    echo '</div>';
}
?>

<h4 class="bold">Property Finder API Configuration</h4>

<div class="row tw-flex tw-items-center ">
    <div class="col-md-5">
        <?php echo render_input('settings[prope_api_key_1]', 'Property Finder API Key Dubai', get_option('prope_api_key_1')); ?>
    </div>
    <div class="col-md-5">
        <?php echo render_input('settings[prope_api_secret_1]', 'Property Finder API Secret Dubai', get_option('prope_api_secret_1'), 'password'); ?>

    </div>
    <div class="col-md-2 tw-mt-3">
        <?php _api_toggle('prope_api_key_1_enabled'); ?>
    </div>
</div>
<div class="row tw-flex tw-items-center">
    <div class="col-md-5">
        <?php echo render_input('settings[prope_api_key_2]', 'Property Finder API Key Abu Dhabi', get_option('prope_api_key_2')); ?>
    </div>
    <div class="col-md-5">
        <?php echo render_input('settings[prope_api_secret_2]', 'Property Finder API Secret Abu Dhabi', get_option('prope_api_secret_2'), 'password'); ?>
    </div>
    <div class="col-md-2 tw-mt-3">
        <?php _api_toggle('prope_api_key_2_enabled'); ?>
    </div>
</div>

<hr />
<h4 class="bold">Bayut API Configuration</h4>
<div class="row tw-flex tw-items-center">
    <div class="col-md-4">
        <?php echo render_input('settings[bayut_api_key_1]', 'Bayut API Key Dubai', get_option('bayut_api_key_1')); ?>
    </div>
    <div class="col-md-2 tw-mt-3">
        <?php _api_toggle('bayut_api_key_1_enabled'); ?>

    </div>
    <div class="col-md-4">
        <?php echo render_input('settings[bayut_api_key_2]', 'Bayut API Key Abu Dhabi', get_option('bayut_api_key_2')); ?>
    </div>
    <div class="col-md-2">
        <?php _api_toggle('bayut_api_key_2_enabled'); ?>
    </div>
</div>
<p class="text-muted" style="margin-bottom:50px;">
        <i class="fa fa-info-circle"></i> Both Dubai and Abu Dhabi are required to be enabled for syncing Bayut Leads.
    </p>
<div class="row tw-flex tw-items-center">
    <div class="col-md-4">
        <?php echo render_input('settings[bayut_listing_api_key_1]', 'Bayut Listing API Key Dubai', get_option('bayut_listing_api_key_1')); ?>
    </div>
    <div class="col-md-2 tw-mt-3">
        <?php _api_toggle('bayut_listing_api_key_1_enabled'); ?>
    </div>
    <div class="col-md-4">
        <?php echo render_input('settings[bayut_listing_api_key_2]', 'Bayut Listing API Key Abu Dhabi', get_option('bayut_listing_api_key_2')); ?>
    </div>
    <div class="col-md-2 tw-mt-3">
        <?php _api_toggle('bayut_listing_api_key_2_enabled'); ?>
    </div>
</div>

<!-- <hr />
<h4 class="bold">Reelly API Configuration</h4>
<div class="row tw-flex tw-items-center">
    <div class="col-md-6">
        <?php echo render_input('settings[reelly_api_key_1]', 'Reelly API Key', get_option('reelly_api_key_1')); ?>
    </div>
    <div class="col-md-2 tw-mt-3">
        <?php _api_toggle('reelly_api_key_1_enabled'); ?>
    </div>
</div> -->


<hr />
<!-- <h4 class="bold">SkyOS API Configuration</h4>
<div class="row">
  <div class="col-md-6">
    <?php //echo render_input('settings[skyos_api_key]', 'SkyOS API Key', get_option('skyos_api_key')); ?>
  </div>
</div>
<hr /> -->


<?php
$fb_app_id              = get_option('fb_app_id');
$fb_app_secret          = get_option('fb_app_secret');
$fb_connected_user_id   = get_option('fb_connected_user_id');
$fb_connected_user_name = get_option('fb_connected_user_name');
$fb_connected_user_mail = get_option('fb_connected_user_email');
$fb_token_expires_at    = get_option('fb_token_expires_at');
$fb_ad_account_id       = get_option('fb_ad_account_id');
$fb_credentials_set     = !empty($fb_app_id) && !empty($fb_app_secret);
$fb_is_connected        = !empty($fb_connected_user_id);
$fb_token_expired       = $fb_is_connected && !empty($fb_token_expires_at) && strtotime($fb_token_expires_at) < time();
$fb_callback_url        = admin_url('social_media/fb_auth/callback');
?>
<h4 class="bold">Meta API Configuration</h4>
<div class="row tw-flex tw-items-center">
    <div class="col-md-5">
        <?php echo render_input('settings[fb_app_id]', 'Meta App ID', $fb_app_id); ?>
    </div>
    <div class="col-md-5">
        <?php echo render_input('settings[fb_app_secret]', 'Meta App Secret', $fb_app_secret, 'password'); ?>
    </div>
    <div class="col-md-2 tw-mt-3">
        <?php _api_toggle('fb_ad_account_id_enabled'); ?>
    </div>
</div>
<p class="text-muted small" style="margin-top:-5px;">
    <i class="fa fa-info-circle"></i>
    Add this URL to your Meta App's <strong>Valid OAuth Redirect URIs</strong>:
    <code><?php echo $fb_callback_url; ?></code>
</p>

<div class="row" style="margin-top:10px;margin-bottom:10px;">
    <?php if ($fb_is_connected) : ?>
        <div class="col-md-7">
            <div style="background:#f5f7fa;border:1px solid #e3e6ea;border-radius:6px;padding:12px 15px;">
                <div>
                    <img src="<?php echo base_url('assets/images/facebookIcon.png'); ?>"
                         alt="Facebook"
                         style="width:18px;height:18px;vertical-align:text-bottom;margin-right:4px;">
                    <strong>Connected as:</strong>
                    <?php echo htmlspecialchars($fb_connected_user_name ?: 'Unknown'); ?>
                    <?php if ($fb_connected_user_mail) : ?>
                        <span class="text-muted">(<?php echo htmlspecialchars($fb_connected_user_mail); ?>)</span>
                    <?php endif; ?>
                </div>
                <?php if ($fb_token_expires_at) : ?>
                    <div class="<?php echo $fb_token_expired ? 'text-danger' : 'text-muted'; ?> small" style="margin-top:4px;">
                        <?php echo $fb_token_expired ? 'Token expired on' : 'Token expires:'; ?>
                        <?php echo $fb_token_expires_at; ?>
                        <?php if ($fb_token_expired) : ?>— please reconnect.<?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-5">
            <a href="<?php echo admin_url('social_media/fb_auth/disconnect'); ?>"
               class="btn btn-danger"
               onclick="return confirm('Disconnect Facebook account?');">
                <i class="fa fa-unlink"></i> Disconnect Facebook
            </a>
            <?php if ($fb_token_expired) : ?>
                <button type="button" id="fb-connect-btn" class="btn btn-primary" style="margin-left:6px;" <?php echo $fb_credentials_set ? '' : 'disabled'; ?>>
                    <i class="fa fa-refresh"></i> Reconnect
                </button>
            <?php endif; ?>
        </div>
    <?php else : ?>
        <div class="col-md-12">
            <button type="button" id="fb-connect-btn" class="btn btn-primary" <?php echo $fb_credentials_set ? '' : 'disabled'; ?>>
                <img src="<?php echo base_url('assets/images/facebookIcon.png'); ?>"
                     alt=""
                     style="width:16px;height:16px;vertical-align:text-bottom;margin-right:6px;">
                Connect Facebook Account
            </button>
            <?php if (!$fb_credentials_set) : ?>
                <span class="text-muted" style="margin-left:8px;">
                    Enter Meta App ID and Secret above and save settings to enable.
                </span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
(function () {
    var connectBtn = document.getElementById('fb-connect-btn');
    if (!connectBtn) return;

    connectBtn.addEventListener('click', function () {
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
                alert(e.data.message || 'Facebook connection failed.');
            }
        });
    });
})();
</script>