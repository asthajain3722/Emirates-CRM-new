<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php include_once(APPPATH . 'views/admin/includes/helpers_bottom.php'); ?>

<script type="text/javascript" src="<?php echo base_url() . 'assets/sdk-code/lib/ys-webrtc.umd.js'; ?>"></script>

<?php hooks()->do_action('before_js_scripts_render'); ?>

<?php echo app_compile_scripts();

/**
 * Global function for custom field of type hyperlink
 */
echo get_custom_fields_hyperlink_js_function(); ?>
<?php
/**
 * Check for any alerts stored in session
 */
app_js_alerts();
?>
<?php
/**
 * Check pusher real time notifications
 */


if (get_option('pusher_realtime_notifications') == 1) { ?>
  <script type="text/javascript">
    $(function () {
      // Enable pusher logging - don't include this in production
      // Pusher.logToConsole = true;
      <?php $pusher_options = hooks()->apply_filters('pusher_options', array(['disableStats' => true]));
      if (!isset($pusher_options['cluster']) && get_option('pusher_cluster') != '') {
        $pusher_options['cluster'] = get_option('pusher_cluster');
      }
      ?>
      var pusher_options = <?php echo json_encode($pusher_options); ?>;
      var pusher = new Pusher("<?php echo get_option('pusher_app_key'); ?>", pusher_options);
      var channel = pusher.subscribe('notifications-channel-<?php echo get_staff_user_id(); ?>');
      channel.bind('notification', function (data) {
        // Play notification sound
        var audio = new Audio('<?php echo base_url("assets/notification-sound.wav"); ?>');
        audio.play().catch(function (error) {
          console.log('Notification sound play failed:', error);
        });
        fetch_notifications();
      });
    });
  </script>
<?php } ?>
<?php app_admin_footer(); ?>
<script type="text/javascript">

  //new code added by Darshan chavda. Note: Do not edit this code.
  var _is_admin = '<?php echo is_admin(); ?>';
</script>

<script type="text/javascript">
  // Get all menu from document
  document.querySelectorAll('.triggerButton').forEach(OpenMenu);

  // Menu Open and Close function
  function OpenMenu(active) {
    if (active.classList.contains('triggerButton') === true) {
      active.addEventListener('click', function (e) {
        e.preventDefault();

        if (this.nextElementSibling.classList.contains('active') === true) {
          // Close the clicked dropdown
          this.parentElement.classList.remove('active');
          this.nextElementSibling.classList.remove('active');

        } else {
          // Close the opend dropdown
          closeMenu();
          // add the open and active class(Opening the DropDown)
          this.parentElement.classList.add('active');
          this.nextElementSibling.classList.add('active');
        }
      });
    }
  };

  // Close the openend Menu
  function closeMenu() {
    // remove the open and active class from other opened Moenu (Closing the opend Menu)
    document.querySelectorAll('.radial').forEach(function (container) {
      container.classList.remove('active')
    });

    document.querySelectorAll('.radialMenu').forEach(function (menu) {
      menu.classList.remove('active');
    });
  }
</script>