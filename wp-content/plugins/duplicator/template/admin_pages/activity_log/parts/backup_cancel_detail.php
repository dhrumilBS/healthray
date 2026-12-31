<?php

/**
 * Detail view of a request to cancel a Backup or its transfer in the activity log
 */

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \Duplicator\Core\Controllers\ControllersManager $ctrlMng
 * @var \Duplicator\Core\Views\TplMng  $tplMng
 */
$data = $tplMng->getDataValueArrayRequired('data');
?>
<div class="dup-log-detail-meta">
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('Requested By:', 'duplicator'); ?></strong>
        <span class="dup-log-type">
            <?php echo esc_html($data['user_display']); ?>
            (<?php echo esc_html($data['role']); ?>)
        </span>
    </div>
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('IP Address:', 'duplicator'); ?></strong>
        <span class="dup-log-type"><?php echo esc_html($data['ip_address']); ?></span>
    </div>
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('Page:', 'duplicator'); ?></strong>
        <span class="dup-log-type"><?php echo esc_html($data['screen']); ?></span>
    </div>
    <div class="dup-log-type-wrapper">
        <span class="dup-log-type">
            <?php esc_html_e(
                'The Backup stops at its next step; one that finishes before then stays complete. Its own events show how it ended.',
                'duplicator'
            ); ?>
        </span>
    </div>
</div>
