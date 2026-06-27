<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<div id="wrapper">
<div class="content">
<div class="row">
<div class="col-md-12">

<div class="tw-flex tw-justify-between tw-items-center tw-mb-4">
    <h4>Edit Facebook Post</h4>
    <a href="<?php echo admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts'); ?>" class="btn btn-default">
        <i class="fa fa-list"></i> View Posts
    </a>
</div>

<div class="panel_s">
<div class="panel-body">

<form method="post"
action="<?php echo admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_posts/edit/' . $post->id); ?>"
enctype="multipart/form-data">

<?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>

<div class="row">

<div class="col-md-8">

    <div class="form-group">
        <label>Select Page</label>
        <select name="page_id" id="page_select" class="form-control" required>
            <option value="">Select Page</option>
            <?php foreach ($pages as $page): ?>
                <option value="<?php echo $page['id']; ?>"
                    data-token="<?php echo $page['access_token']; ?>"
                    <?php if ($post->page_id == $page['id']) echo 'selected'; ?>>
                    <?php echo $page['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <input type="hidden" name="page_token" id="page_token" value="<?php echo $post->page_token; ?>">

    <div class="form-group">
        <label>Message</label>
        <textarea name="message"
                  class="form-control post-message"
                  rows="6"
                  required><?php echo $post->message; ?></textarea>
    </div>

    <div class="form-group">
        <label>Image</label>
        <input type="file"
               name="image"
               class="form-control"
               id="post_image"
               accept="image/*">

        <?php if ($post->image): ?>
            <div class="tw-mt-2" id="current_image_container">
                <p class="text-muted">Current Image:</p>
                <img src="<?php echo base_url(SOCIAL_MEDIA_FB_POSTS_UPLOAD_URL . $post->image); ?>"
                     style="max-width:100%; max-height:200px; width:auto; height:auto; border-radius:6px; border:1px solid #ddd;">
                <small class="tw-block tw-mt-1">
                    <i class="fa fa-info-circle"></i> Uploading a new image will replace this one
                </small>
            </div>
        <?php endif; ?>
    </div>

    <div class="text-right">
        <button type="submit"
                name="status"
                value="draft"
                class="btn btn-default">
            <i class="fa fa-pencil"></i> Save Draft
        </button>
        <button type="submit"
                name="status"
                value="posted"
                class="btn btn-primary">
            <i class="fa fa-facebook"></i> Post Now
        </button>
    </div>

</div>

<div class="col-md-4">

    <div style="border:1px solid #ddd; border-radius:8px; background:#fff; box-shadow:0 2px 4px rgba(0,0,0,0.1);">

        <div style="padding:12px; display:flex; align-items:center; border-bottom:1px solid #eee;">
            <div>
                <strong id="preview_page_name">
                    <?php
                        $selected_page_name = 'Your Page';
                        foreach ($pages as $page) {
                            if ($page['id'] == $post->page_id) {
                                $selected_page_name = $page['name'];
                                break;
                            }
                        }
                        echo $selected_page_name;
                    ?>
                </strong>
                <br>
                <small class="text-muted">Just now &middot; <i class="fa fa-globe"></i></small>
            </div>
        </div>

        <div style="padding:12px;">
            <p id="preview_text" style="font-size:14px; line-height:1.5; margin-bottom:12px;">
                <?php echo !empty($post->message) ? htmlspecialchars($post->message) : 'Your post preview will appear here...'; ?>
            </p>

            <div style="text-align:center; background:#f5f5f5; border-radius:8px; padding:10px; border:1px solid #eee;">
                <?php if ($post->image && file_exists(SOCIAL_MEDIA_FB_POSTS_UPLOAD_PATH . $post->image)): ?>
                    <img id="preview_image"
                         src="<?php echo base_url(SOCIAL_MEDIA_FB_POSTS_UPLOAD_URL . $post->image); ?>"
                         style="max-width:100%; max-height:400px; width:auto; height:auto; border-radius:8px; box-shadow:0 2px 4px rgba(0,0,0,0.1);">
                <?php else: ?>
                    <img id="preview_image"
                         style="max-width:100%; max-height:400px; width:auto; height:auto; display:none;">
                <?php endif; ?>

                <div id="new_image_preview" style="margin-top:10px;"></div>

                <div id="no_image_placeholder" style="padding:30px; color:#999; <?php echo ($post->image) ? 'display:none;' : ''; ?>">
                    <i class="fa fa-image fa-3x"></i>
                    <p>No image selected</p>
                </div>
            </div>
        </div>

        <div style="display:flex; justify-content:space-around; padding:10px 12px; border-top:1px solid #eee; color:#65676b; font-size:14px;">
            <span><i class="fa fa-thumbs-up"></i> Like</span>
            <span><i class="fa fa-comment"></i> Comment</span>
            <span><i class="fa fa-share"></i> Share</span>
        </div>

    </div>

    <p class="tw-mt-2 text-muted">
        <i class="fa fa-eye"></i> This is how your post will look on Facebook
    </p>

</div>

</div>

</form>

</div>
</div>

</div>
</div>
</div>
</div>

<?php init_tail(); ?>

<script>
$(document).ready(function(){

    $('button[type="submit"]').on('click', function() {
        var btn = $(this);
        setTimeout(function(){
            btn.prop('disabled', true);
            btn.text('Please wait...');
        }, 100);
    });

    $('#page_select').change(function(){
        var token = $(this).find(':selected').data('token');
        var name = $(this).find(':selected').text();
        var initial = name.charAt(0).toUpperCase();

        $('#page_token').val(token);
        $('#preview_page_name').text(name);
        $('#preview_initial').text(initial);
    });

    $('.post-message').on('keyup change', function(){
        var text = $(this).val();
        if (text == '') {
            $('#preview_text').text('Your post preview will appear here...');
        } else {
            $('#preview_text').text(text);
        }
    });

    $('#post_image').change(function(){
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e){
                $('#current_image_container').hide();
                $('#no_image_placeholder').hide();

                $('#preview_image')
                    .attr('src', e.target.result)
                    .css({
                        'max-width': '100%',
                        'max-height': '400px',
                        'width': 'auto',
                        'height': 'auto',
                        'display': 'inline-block'
                    })
                    .show();

                $('#new_image_preview').html('<small class="text-info"><i class="fa fa-info-circle"></i> New image will replace existing one</small>');
            };
            reader.readAsDataURL(file);
        } else {
            <?php if ($post->image): ?>
                $('#preview_image')
                    .attr('src', '<?php echo base_url(SOCIAL_MEDIA_FB_POSTS_UPLOAD_URL . $post->image); ?>')
                    .show();
                $('#current_image_container').show();
                $('#no_image_placeholder').hide();
            <?php else: ?>
                $('#preview_image').hide();
                $('#no_image_placeholder').show();
            <?php endif; ?>
            $('#new_image_preview').empty();
        }
    });

    var initial = $('#preview_page_name').text().charAt(0).toUpperCase();
    $('#preview_initial').text(initial);
});
</script>

<style>
#preview_initial {
    background: #1877f2;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 18px;
}

.preview-card {
    transition: all 0.2s ease;
}

.preview-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

#preview_image {
    object-fit: contain;
    background-color: #fafafa;
}
</style>
