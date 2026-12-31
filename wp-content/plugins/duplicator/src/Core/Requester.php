<?php

declare(strict_types=1);

namespace Duplicator\Core;

/**
 * The types of who can ask the plugin to do something, and the name shown for each.
 */
final class Requester
{
    const TYPE_UI      = 'ui';
    const TYPE_WP_CLI  = 'wp-cli';
    const TYPE_ABILITY = 'ability';
    const TYPE_API     = 'api';
    const TYPE_SYSTEM  = 'system';

    /**
     * @param string $type One of the TYPE_* constants
     *
     * @return string Name shown for the type, empty when it has none
     */
    public static function getLabelByType(string $type): string
    {
        $labels = [
            self::TYPE_WP_CLI  => 'WP-CLI',
            self::TYPE_ABILITY => 'AI Assistant',
        ];

        return $labels[$type] ?? '';
    }
}
