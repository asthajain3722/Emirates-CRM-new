<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Fb_auth extends AdminController
{
    private $api_version = 'v19.0';

    private $scopes = 'pages_show_list,ads_management,ads_read,business_management,instagram_basic,instagram_content_publish,pages_read_engagement,pages_manage_metadata,pages_manage_ads,pages_manage_posts,public_profile,email';

    public function connect()
    {
        if (!is_admin()) {
            access_denied('Facebook Connect');
        }

        $app_id     = get_option('fb_app_id');
        $app_secret = get_option('fb_app_secret');

        if (empty($app_id) || empty($app_secret)) {
            $this->render_popup_close('error', 'Meta App ID and Secret are required. Save them in Settings first.');
            return;
        }

        $auth_url = 'https://www.facebook.com/' . $this->api_version . '/dialog/oauth?'
            . http_build_query([
                'client_id'     => $app_id,
                'redirect_uri'  => $this->redirect_uri(),
                'state'         => $this->generate_state(),
                'response_type' => 'code',
                'scope'         => $this->scopes,
                'auth_type'     => 'reauthenticate',
            ]);

        redirect($auth_url);
    }

    public function callback()
    {
        if (!is_admin()) {
            access_denied('Facebook Connect');
        }

        $code              = $this->input->get('code');
        $state             = $this->input->get('state');
        $error             = $this->input->get('error');
        $error_reason      = $this->input->get('error_reason');
        $error_description = $this->input->get('error_description');

        if ($error) {
            $is_user_cancel = $error === 'access_denied' || $error_reason === 'user_denied';

            if ($is_user_cancel) {
                $this->render_popup_close('cancelled', 'Facebook connection cancelled.');
                return;
            }

            log_activity('fb error: '. json_encode(["error" => $error, "error_reason" => $error_reason, "error_description" => $error_description]));
            $this->render_popup_close('error', $error_description ?: $error);
            return;
        }

        if (!$code || !$this->verify_state($state)) {
            $this->render_popup_close('error', 'Invalid OAuth state or missing authorization code.');
            return;
        }

        $app_id     = get_option('fb_app_id');
        $app_secret = get_option('fb_app_secret');

        $token_data = $this->http_get_json('https://graph.facebook.com/' . $this->api_version . '/oauth/access_token?'
            . http_build_query([
                'client_id'     => $app_id,
                'client_secret' => $app_secret,
                'redirect_uri'  => $this->redirect_uri(),
                'code'          => $code,
            ]));

        if (empty($token_data['access_token'])) {
            log_activity('fb error empty accesstoken: '. json_encode($token_data));

            $msg = $token_data['error']['message'] ?? 'Failed to exchange code for token.';
            $this->render_popup_close('error', $msg);
            return;
        }

        $short_lived = $token_data['access_token'];

        $long_data = $this->http_get_json('https://graph.facebook.com/' . $this->api_version . '/oauth/access_token?'
            . http_build_query([
                'grant_type'        => 'fb_exchange_token',
                'client_id'         => $app_id,
                'client_secret'     => $app_secret,
                'fb_exchange_token' => $short_lived,
            ]));

        $access_token = $long_data['access_token'] ?? $short_lived;
        $expires_in   = (int) ($long_data['expires_in'] ?? 0);

        $profile = $this->http_get_json('https://graph.facebook.com/' . $this->api_version . '/me?'
            . http_build_query([
                'fields'       => 'id,name,email',
                'access_token' => $access_token,
            ]));

        if (empty($profile['id'])) {
            log_activity('fb error profile id missing: '. json_encode($profile));
            $msg = $profile['error']['message'] ?? 'Failed to fetch Facebook profile.';
            $this->render_popup_close('error', $msg);
            return;
        }

        update_option('fb_access_token', $access_token);
        update_option('fb_connected_user_id', $profile['id']);
        update_option('fb_connected_user_name', $profile['name'] ?? '');
        update_option('fb_connected_user_email', $profile['email'] ?? '');
        update_option('fb_token_expires_at', $expires_in ? date('Y-m-d H:i:s', time() + $expires_in) : '');

        $this->render_popup_close('success', 'Facebook connected as ' . ($profile['name'] ?? 'Unknown'));
    }

    public function disconnect()
    {
        if (!is_admin()) {
            access_denied('Facebook Disconnect');
        }

        update_option('fb_access_token', '');
        update_option('fb_connected_user_id', '');
        update_option('fb_connected_user_name', '');
        update_option('fb_connected_user_email', '');
        update_option('fb_token_expires_at', '');
        update_option('fb_ad_account_id', '');

        set_alert('success', 'Facebook account disconnected.');
        redirect(admin_url('settings?group=third_party_apis'));
    }

    public function ad_accounts()
    {
        if (!has_permission('social_media_report', '', 'view')) {
            ajax_access_denied();
        }

        $access_token = get_option('fb_access_token');

        if (empty($access_token)) {
            echo json_encode(['status' => 'error', 'message' => 'Facebook account not connected.']);
            return;
        }

        $data = $this->http_get_json('https://graph.facebook.com/' . $this->api_version . '/me/adaccounts?'
            . http_build_query([
                'fields'       => 'id,account_id,name,currency,account_status',
                'access_token' => $access_token,
            ]));

        if (isset($data['error'])) {
            echo json_encode(['status' => 'error', 'message' => $data['error']['message']]);
            return;
        }

        echo json_encode([
            'status'   => 'success',
            'accounts' => $data['data'] ?? [],
        ]);
    }

    public function pages()
    {
        if (!has_permission('social_media_post', '', 'view')) {
            ajax_access_denied();
        }

        $access_token = get_option('fb_access_token');

        if (empty($access_token)) {
            echo json_encode(['status' => 'error', 'message' => 'Facebook account not connected.']);
            return;
        }

        $data = $this->http_get_json('https://graph.facebook.com/' . $this->api_version . '/me/accounts?'
            . http_build_query([
                'fields'       => 'id,name,access_token',
                'access_token' => $access_token,
            ]));

        if (isset($data['error'])) {
            echo json_encode(['status' => 'error', 'message' => $data['error']['message']]);
            return;
        }

        echo json_encode([
            'status' => 'success',
            'pages'  => $data['data'] ?? [],
        ]);
    }

    private function redirect_uri()
    {
        return admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_auth/callback');
    }

    private function http_get_json($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?: [];
    }

    private function generate_state()
    {
        $state = bin2hex(random_bytes(16));
        $this->session->set_userdata('fb_oauth_state', $state);
        return $state;
    }

    private function verify_state($state)
    {
        $stored = $this->session->userdata('fb_oauth_state');
        $this->session->unset_userdata('fb_oauth_state');
        return !empty($stored) && !empty($state) && hash_equals($stored, $state);
    }

    private function render_popup_close($status, $message)
    {
        $payload = json_encode(['status' => $status, 'message' => $message]);
        ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facebook Connect</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding-top: 60px; }
        .ok    { color: #2e7d32; font-size: 18px; }
        .err   { color: #c62828; font-size: 16px; }
        .info  { color: #555;    font-size: 16px; }
        .muted { color: #888; font-size: 13px; margin-top: 12px; }
    </style>
</head>
<body>
    <div class="<?php echo $status === 'success' ? 'ok' : ($status === 'cancelled' ? 'info' : 'err'); ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
    <p class="muted">You can close this window.</p>
    <script>
        try {
            if (window.opener && !window.opener.closed) {
                window.opener.postMessage(<?php echo $payload; ?>, '*');
            }
        } catch (e) { console.error(e); }
        setTimeout(function () { window.close(); }, 1500);
    </script>
</body>
</html>
        <?php
    }
}
