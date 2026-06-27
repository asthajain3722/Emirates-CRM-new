<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Fb_posts extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('fb_posts_model');
    }

    public function index()
    {
        if (!has_permission('social_media_post', '', 'view')) {
            access_denied('Facebook Posts');
        }

        $data['title'] = 'Facebook Posts';
        $this->load->view('admin/fb_posts/manage', $data);
    }

    public function get_facebook_pages()
    {
        if (!has_permission('social_media_post', '', 'view')) {
            access_denied('Facebook Posts');
        }

        $access_token = get_option('fb_access_token');

        if (!$access_token) {
            set_alert('warning', 'Facebook account is not connected. Connect it from Settings → Meta API Configuration.');
            return [];
        }

        $expires_at = get_option('fb_token_expires_at');
        if (!empty($expires_at) && strtotime($expires_at) < time()) {
            set_alert('warning', 'Facebook access token has expired. Please reconnect from Settings → Meta API Configuration.');
            return [];
        }

        $url = "https://graph.facebook.com/v19.0/me/accounts?access_token=" . $access_token;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        if (curl_error($ch)) {
            log_message('error', 'Curl Error: ' . curl_error($ch));
            return [];
        }

        curl_close($ch);

        $result = json_decode($response, true);
        $pages  = [];

        if (isset($result['data'])) {
            foreach ($result['data'] as $page) {
                $pages[] = [
                    'id'           => $page['id'],
                    'name'         => $page['name'],
                    'access_token' => $page['access_token'],
                ];
            }
        }

        return $pages;
    }

    public function create()
    {
        if (!has_permission('social_media_post', '', 'create')) {
            access_denied('Facebook Posts');
        }

        if (!$this->input->post()) {
            $data['title'] = 'Create Post';
            $data['pages'] = $this->get_facebook_pages();
            $this->load->view('admin/fb_posts/create', $data);
            return;
        }

        $page_id    = $this->input->post('page_id');
        $page_token = $this->input->post('page_token');
        $message    = $this->input->post('message');
        $status     = $this->input->post('status');
        $image_name = null;

        if (!$page_id || !$page_token) {
            set_alert('danger', 'Please select a page.');
            redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts/create'));
        }

        if (!empty($_FILES['image']['name'])) {
            if (!is_dir(SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH)) {
                mkdir(SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH, 0755, true);
            }

            $config['upload_path']   = SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 5120;
            $config['encrypt_name']  = true;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $image_name  = $upload_data['file_name'];
            }
        }

        $data = [
            'page_id'    => $page_id,
            'page_token' => $page_token,
            'message'    => $message,
            'image'      => $image_name,
            'status'     => $status,
            'dateadded'  => date('Y-m-d H:i:s'),
        ];

        $post_id = $this->fb_posts_model->insert($data);

        if ($status == 'posted') {
            $post = $this->fb_posts_model->get($post_id);

            if (empty($post->facebook_post_id)) {
                $this->post_to_facebook($post_id, $page_token);
            }

            if (empty($post->instagram_post_id)) {
                $this->post_to_instagram($post_id, $page_token);
            }
        }

        set_alert('success', 'Post saved successfully.');
        redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts'));
    }

    private function post_to_facebook($post_id, $page_token)
    {
        $post = $this->fb_posts_model->get($post_id);

        if (!$post) {
            log_message('error', "Post not found: $post_id");
            return false;
        }

        $page_id = $post->page_id;

        if (empty($page_token)) {
            $this->fb_posts_model->update($post_id, [
                'status'   => 'failed',
                'response' => 'No page token',
            ]);
            return false;
        }

        $ch = curl_init();

        if (!empty($post->image)) {
            $url        = "https://graph.facebook.com/v19.0/$page_id/photos";
            $image_path = SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH . $post->image;

            if (!file_exists($image_path)) {
                $this->fb_posts_model->update($post_id, [
                    'status'   => 'failed',
                    'response' => 'Image file not found',
                ]);
                return false;
            }

            $post_fields = [
                'message'      => $post->message,
                'source'       => new CURLFile($image_path),
                'published'    => true,
                'access_token' => $page_token,
            ];

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
        } else {
            $url       = "https://graph.facebook.com/v19.0/$page_id/feed";
            $post_data = json_encode([
                'message'      => $post->message,
                'access_token' => $page_token,
            ]);

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($post_data),
            ]);
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response  = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error     = curl_error($ch);
        curl_close($ch);

        if ($error) {
            $this->fb_posts_model->update($post_id, [
                'status'   => 'failed',
                'response' => 'CURL Error: ' . $error,
            ]);
            return false;
        }

        $result = json_decode($response, true);

        if ($http_code == 200 && isset($result['id'])) {
            $this->fb_posts_model->update($post_id, [
                'status'           => 'posted',
                'facebook_post_id' => $result['id'],
                'response'         => $response,
            ]);
            return $result['id'];
        }

        $error_msg = isset($result['error']['message']) ? $result['error']['message'] : $response;
        $this->fb_posts_model->update($post_id, [
            'status'   => 'failed',
            'response' => $error_msg,
        ]);
        return false;
    }

    private function post_to_instagram($post_id, $page_token)
    {
        $post = $this->fb_posts_model->get($post_id);

        if (!$post || empty($post->image)) {
            return false;
        }

        $page_id    = $post->page_id;
        $image_path = SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH . $post->image;

        if (!file_exists($image_path)) {
            $this->fb_posts_model->update($post_id, [
                'instagram_status'   => 'failed',
                'instagram_response' => 'Image not found',
            ]);
            return false;
        }

        // STEP 1: Upload image to Facebook unpublished
        $fb_photo_url = "https://graph.facebook.com/v25.0/{$page_id}/photos";
        $fb_fields    = [
            'source'       => new CURLFile($image_path),
            'published'    => false,
            'access_token' => $page_token,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $fb_photo_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fb_fields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $fb_response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (empty($fb_response['id'])) {
            $this->fb_posts_model->update($post_id, [
                'instagram_status'   => 'failed',
                'instagram_response' => 'Facebook upload failed',
            ]);
            return false;
        }

        $photo_id = $fb_response['id'];

        // STEP 2: Get CDN URL
        $photo_info_url = "https://graph.facebook.com/v25.0/{$photo_id}?fields=images&access_token={$page_token}";
        $photo_info     = json_decode(file_get_contents($photo_info_url), true);

        if (empty($photo_info['images'][0]['source'])) {
            $this->fb_posts_model->update($post_id, [
                'instagram_status'   => 'failed',
                'instagram_response' => 'Cannot get Facebook CDN URL',
            ]);
            return false;
        }

        $cdn_url = $photo_info['images'][0]['source'];

        // STEP 3: Get Instagram ID
        $ig_url    = "https://graph.facebook.com/v25.0/{$page_id}?fields=instagram_business_account&access_token={$page_token}";
        $ig_result = json_decode(file_get_contents($ig_url), true);

        if (empty($ig_result['instagram_business_account']['id'])) {
            $this->fb_posts_model->update($post_id, [
                'instagram_status'   => 'failed',
                'instagram_response' => 'Instagram not connected',
            ]);
            return false;
        }

        $instagram_id = $ig_result['instagram_business_account']['id'];

        // STEP 4: Create media container
        $media_url    = "https://graph.facebook.com/v25.0/{$instagram_id}/media";
        $media_fields = [
            'image_url'    => $cdn_url,
            'caption'      => $post->message,
            'access_token' => $page_token,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $media_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $media_fields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $media_response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (empty($media_response['id'])) {
            $this->fb_posts_model->update($post_id, [
                'instagram_status'   => 'failed',
                'instagram_response' => json_encode($media_response),
            ]);
            return false;
        }

        $creation_id = $media_response['id'];

        // STEP 5: Publish
        $publish_url    = "https://graph.facebook.com/v25.0/{$instagram_id}/media_publish";
        $publish_fields = [
            'creation_id'  => $creation_id,
            'access_token' => $page_token,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $publish_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $publish_fields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $publish_response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (isset($publish_response['id'])) {
            $this->fb_posts_model->update($post_id, [
                'instagram_status'   => 'posted',
                'instagram_post_id'  => $publish_response['id'],
                'instagram_response' => json_encode($publish_response),
            ]);
            return true;
        }

        $this->fb_posts_model->update($post_id, [
            'instagram_status'   => 'failed',
            'instagram_response' => json_encode($publish_response),
        ]);
        return false;
    }

    public function get_posts_table()
    {
        if (!has_permission('social_media_post', '', 'view')) {
            ajax_access_denied();
        }

        $page_id = $this->input->get('page_id') ?: $this->input->post('page_id');
        $posts   = $this->fb_posts_model->get_all($page_id);

        $can_edit   = has_permission('social_media_post', '', 'edit');
        $can_delete = has_permission('social_media_post', '', 'delete');
        $edit_base  = admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts/edit/');
        $del_base   = admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts/delete/');

        $data = [];

        foreach ($posts as $post) {
            if (!empty($post->image) && file_exists(SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH . $post->image)) {
                $image = '<img src="' . base_url(SOCIAL_MEDIA_FB_POSTS_UPLOAD_URL . $post->image) . '" '
                       . 'style="width:60px;height:60px;object-fit:cover;border-radius:6px;">';
            } else {
                $image = '<span class="text-muted">No Image</span>';
            }

            if ($post->status == 'posted') {
                $status = '<span class="label label-success">Posted</span>';
            } elseif ($post->status == 'draft') {
                $status = '<span class="label label-default">Draft</span>';
            } elseif ($post->status == 'failed') {
                $status = '<span class="label label-danger">Failed</span>';
            } else {
                $status = '<span class="label label-warning">' . htmlspecialchars($post->status) . '</span>';
            }

            if ($post->instagram_status == 'posted') {
                $insta_status = '<span class="label label-success">Posted</span>';
            } elseif ($post->instagram_status == 'failed') {
                $insta_status = '<span class="label label-danger">Failed</span>';
            } else {
                $insta_status = '<span class="label label-default">Draft</span>';
            }

            if ($can_edit && $post->status == 'draft') {
                $edit_action = '<a href="' . $edit_base . (int) $post->id . '" class="btn btn-info btn-sm">Edit</a>';
            } else {
                $edit_action = '-';
            }

            if ($can_delete) {
                $delete_action = '<a href="' . $del_base . (int) $post->id . '" '
                               . 'class="btn btn-danger btn-sm" '
                               . 'onclick="return confirm(\'Are you sure you want to delete this draft?\');">Delete</a>';
            } else {
                $delete_action = '-';
            }

            $data[] = [
                $image,
                htmlspecialchars($post->message),
                $status,
                $insta_status,
                $post->dateadded,
                $edit_action,
                $delete_action,
            ];
        }

        echo json_encode(['data' => $data]);
    }

    public function edit($id)
    {
        if (!has_permission('social_media_post', '', 'edit')) {
            access_denied('Facebook Posts');
        }

        $post = $this->fb_posts_model->get($id);

        if (!$post) {
            show_404();
        }

        if ($this->input->post()) {
            $page_id    = $this->input->post('page_id') ?: $post->page_id;
            $page_token = $this->input->post('page_token') ?: $post->page_token;

            $data = [
                'message'    => $this->input->post('message'),
                'status'     => $this->input->post('status'),
                'page_id'    => $page_id,
                'page_token' => $page_token,
            ];

            if (!empty($_FILES['image']['name'])) {
                if (!is_dir(SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH)) {
                    mkdir(SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH, 0755, true);
                }

                $config['upload_path']   = SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH;
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['encrypt_name']  = true;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('image')) {
                    $upload         = $this->upload->data();
                    $data['image']  = $upload['file_name'];

                    if ($post->image && file_exists(SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH . $post->image)) {
                        unlink(SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH . $post->image);
                    }
                } else {
                    log_message('error', $this->upload->display_errors());
                }
            }

            $this->fb_posts_model->update($id, $data);

            $updated_post = $this->fb_posts_model->get($id);

            if ($updated_post->status == 'posted') {
                $fb_result = $this->post_to_facebook($id, $updated_post->page_token);
                $ig_result = $this->post_to_instagram($id, $updated_post->page_token);

                log_message('error', 'FB POST RESULT: ' . json_encode($fb_result));
                log_message('error', 'IG POST RESULT: ' . json_encode($ig_result));
            }

            set_alert('success', 'Post updated successfully');
            redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts'));
        }

        $data['post']  = $post;
        $data['pages'] = $this->get_facebook_pages();
        $this->load->view('admin/fb_posts/edit', $data);
    }

    public function delete($id)
    {
        if (!has_permission('social_media_post', '', 'delete')) {
            access_denied('Facebook Posts');
        }

        $post = $this->fb_posts_model->get($id);

        if (!$post) {
            set_alert('danger', 'Post not found');
            redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts'));
        }

        if (!empty($post->image)) {
            $path = SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH . $post->image;
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $this->fb_posts_model->delete($id);

        set_alert('success', 'Post deleted successfully');
        redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts'));
    }
}
