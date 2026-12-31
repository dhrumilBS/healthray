<?php

namespace Duplicator\Utils\UsageStatistics;

use Duplicator\Models\GlobalEntity;
use Duplicator\Libs\Snap\SnapServer;
use Duplicator\Libs\Snap\SnapWP;
use Duplicator\Libs\WpUtils\WpDbUtils;
use Duplicator\Package\Archive\PackageArchive;
use Exception;

class StatsUtil
{
    /**
     * Web server family detected from the request signature.
     *
     * @return string One of the SnapServer::WEBSERVER_* constants
     */
    public static function getServerFamily(): string
    {
        return SnapServer::parseServerSoftware(SnapServer::getServerSoftware())['family'];
    }

    /**
     * Get db mode
     *
     * @return string
     */
    public static function getDbBuildMode(): string
    {
        switch (WpDbUtils::getBuildMode()) {
            case WpDbUtils::BUILD_MODE_MYSQLDUMP:
                return 'mysqldump';
            case WpDbUtils::BUILD_MODE_PHP_MULTI_THREAD:
                return 'php-multi';
            case WpDbUtils::BUILD_MODE_PHP_SINGLE_THREAD:
                return 'php-single';
            default:
                throw new Exception('Unknown db build mode');
        }
    }

    /**
     * Get archive mode
     *
     * @return string
     */
    public static function getArchiveBuildMode(): string
    {
        $global = GlobalEntity::getInstance();
        switch ($global->getBuildMode()) {
            case PackageArchive::BUILD_MODE_ZIP_ARCHIVE:
                if ($global->getZipArchiveMode() == PackageArchive::ZIP_MODE_MULTI_THREAD) {
                    return 'zip-multi';
                } else {
                    return 'zip-single';
                }
            case PackageArchive::BUILD_MODE_DUP_ARCHIVE:
                return 'dup';
            default:
                return 'shellzip';
        }
    }





    /**
     * Get am family plugins
     *
     * @return string
     */
    public static function getAmFamily(): string
    {
        $plugins = [
            'dup-lite' => 'duplicator/duplicator.php',
            'dup-pro'  => 'duplicator-pro/duplicator-pro.php',
        ];

        $result = [];
        foreach ($plugins as $name => $file) {
            if (SnapWP::isPluginInstalled($file)) {
                $result[] = $name;
            }
        }

        return implode(',', $result);
    }



    /**
     * Sanitize fields with rule string
     * [nullable][type][|max:number]
     * - ?string|max:25
     * - int
     *
     * @param array<string, mixed>  $data  Data
     * @param array<string, string> $rules Rules
     *
     * @return array<string, mixed>
     */
    public static function sanitizeFields($data, $rules)
    {
        foreach ($data as $key => $val) {
            if (!isset($rules[$key])) {
                continue;
            }

            $matches = null;
            if (preg_match('/(\??)(int|float|bool|string)(?:\|max:(\d+))?/', $rules[$key], $matches) !== 1) {
                throw new Exception("Invalid sanitize rule: {$rules[$key]}");
            }

            $nullable = $matches[1] === '?';
            $type     = $matches[2];
            $max      = isset($matches[3]) ? (int) $matches[3] : PHP_INT_MAX;

            if ($nullable && $val === null) {
                continue;
            }

            switch ($type) {
                case 'int':
                    $data[$key] = (int) $val;
                    break;
                case 'float':
                    $data[$key] = (float) $val;
                    break;
                case 'bool':
                    $data[$key] = (bool) $val;
                    break;
                case 'string':
                    $data[$key] = substr((string) $val, 0, $max);
                    break;
                default:
                    throw new Exception("Unknown sanitize rule: {$rules[$key]}");
            }
        }

        return $data;
    }
}
