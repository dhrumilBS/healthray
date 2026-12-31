<?php

/**
 * Detail view of a storage failing or working again in the activity log
 */

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \Duplicator\Core\Controllers\ControllersManager $ctrlMng
 * @var \Duplicator\Core\Views\TplMng  $tplMng
 */
$failing = $tplMng->getDataValueBoolRequired('failing');
$data    = $tplMng->getDataValueArrayRequired('data');
?>
<div class="dup-log-detail-meta">
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('Storage:', 'duplicator'); ?></strong>
        <span class="dup-log-type">
            <?php echo esc_html((string) ($data['storage_name'] ?? '')); ?>
            (<?php echo esc_html((string) ($data['storage_type'] ?? '')); ?>)
        </span>
    </div>
    <?php if ($failing) : ?>
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('Reason:', 'duplicator'); ?></strong>
        <span class="dup-log-type"><?php echo esc_html((string) ($data['reason'] ?? '')); ?></span>
    </div>
    <?php endif; ?>
    <div class="dup-log-type-wrapper">
        <span class="dup-log-type">
            <?php if ($failing) : ?>
                <?php esc_html_e(
                    'Detected when a Backup used the storage. Backups skip it, or keep only their other copies, until a Backup is uploaded to it again.',
                    'duplicator'
                ); ?>
            <?php else : ?>
                <?php esc_html_e('A Backup was uploaded to the storage again.', 'duplicator'); ?>
            <?php endif; ?>
        </span>
    </div>
</div>
