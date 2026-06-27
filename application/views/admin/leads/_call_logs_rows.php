<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if (empty($call_logs_data)) { ?>
    <tr><td colspan="7" class="text-center text-muted"><?php echo _l('no_data_found'); ?></td></tr>
<?php } else { ?>
    <?php foreach ($call_logs_data as $call_log) { ?>
        <tr>
            <td style="width: 5%;"><?php echo $call_log['id']; ?></td>
            <td style="width: 15%;"><?php echo _dt($call_log['time']); ?></td>
            <td style="width: 10%;"><?php echo $call_log['call_from']; ?></td>
            <td style="width: 5%;"><?php echo gmdate('H:i:s', $call_log['talk_duration']); ?></td>
            <td style="width: 5%;"><?php echo $call_log['call_type']; ?></td>
            <td style="width: 10%;"><?php echo ucwords(strtolower($call_log['disposition'])); ?></td>
            <td style="width: 5%;">
                <a href="#"
                    tabindex="0"
                    class="btn btn-primary new-contact mbot15"
                    id="append-audio-<?php echo $call_log['id']; ?>"
                    onclick="load_audio_file_smart(
                        '<?php echo $call_log['id']; ?>',
                        '<?php echo isset($call_log['recording_link']) ? $call_log['recording_link'] : ''; ?>'
                    ); return false;">
                    <i class="fa-solid fa-play menu-icon"></i>
                </a>
            </td>
        </tr>
    <?php } ?>
<?php } ?>
