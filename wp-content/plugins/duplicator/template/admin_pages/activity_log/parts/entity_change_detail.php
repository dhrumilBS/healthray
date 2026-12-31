<?php

/**
 * Detail view of an entity change in the activity log
 */

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \Duplicator\Core\Controllers\ControllersManager $ctrlMng
 * @var \Duplicator\Core\Views\TplMng  $tplMng
 */
$entityLabel = $tplMng->getDataValueStringRequired('entityLabel');
$data        = $tplMng->getDataValueArrayRequired('data');
$changes     = $data['changes'] ?? [];

$formatValue = static function ($value): string {
    if (is_bool($value)) {
        return $value ? __('Yes', 'duplicator') : __('No', 'duplicator');
    }
    if (is_array($value)) {
        return implode(', ', array_map('strval', $value));
    }
    return (string) $value;
};
?>
<div class="dup-log-detail-meta">
    <div class="dup-log-type-wrapper">
        <strong><?php echo esc_html($entityLabel); ?>:</strong>
        <span class="dup-log-type">
            <?php echo esc_html((string) ($data['entity_name'] ?? '')); ?>
            <?php if (($data['entity_type'] ?? '') !== '') : ?>
                (<?php echo esc_html((string) $data['entity_type']); ?>)
            <?php endif; ?>
        </span>
    </div>
    <?php if (($data['source_name'] ?? '') !== '') : ?>
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('Copied From:', 'duplicator'); ?></strong>
        <span class="dup-log-type"><?php echo esc_html((string) $data['source_name']); ?></span>
    </div>
    <?php endif; ?>
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('Changed By:', 'duplicator'); ?></strong>
        <span class="dup-log-type">
            <?php echo esc_html((string) ($data['user_display'] ?? '')); ?>
            (<?php echo esc_html((string) ($data['role'] ?? '')); ?>)
        </span>
    </div>
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('IP Address:', 'duplicator'); ?></strong>
        <span class="dup-log-type"><?php echo esc_html((string) ($data['ip_address'] ?? '')); ?></span>
    </div>
    <div class="dup-log-type-wrapper">
        <strong><?php esc_html_e('Page:', 'duplicator'); ?></strong>
        <span class="dup-log-type"><?php echo esc_html((string) ($data['screen'] ?? '')); ?></span>
    </div>

    <?php if ($changes !== []) : ?>
        <div class="dup-log-type-wrapper">
            <strong><?php esc_html_e('Fields Changed:', 'duplicator'); ?></strong><br>
            <div class="margin-top-1">
                <table class="widefat dup-table-list striped dup-activity-log-table small">
                    <thead>
                        <tr>
                            <th scope="col" class="manage-column"><?php esc_html_e('Field', 'duplicator'); ?></th>
                            <th scope="col" class="manage-column"><?php esc_html_e('Before', 'duplicator'); ?></th>
                            <th scope="col" class="manage-column"><?php esc_html_e('After', 'duplicator'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($changes as $field => $values) : ?>
                        <tr>
                            <td class="font-bold"><?php echo esc_html((string) $field); ?></td>
                            <td><?php echo esc_html($formatValue($values[0] ?? '')); ?></td>
                            <td class="success-color"><?php echo esc_html($formatValue($values[1] ?? '')); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
