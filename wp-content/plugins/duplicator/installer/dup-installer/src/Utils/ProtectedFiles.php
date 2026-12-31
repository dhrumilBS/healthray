<?php

namespace Duplicator\Installer\Utils;

/**
 * Files of the installer folder that hold secrets, such as passwords, and that the web server must never return.
 * They are PHP files whose first line exits, so a request for them runs PHP and gets no content, on every server
 * that runs PHP, without server rules.
 *
 * The bootstrap inlines this class in installer.php: it depends on no other class.
 */
class ProtectedFiles
{
    /** @var string First line of a protected file */
    const EXIT_LINE = "<?php exit; ?>\n";

    /** @var string Index of a folder, against directory listing */
    const INDEX_FILE_NAME = 'index.php';

    /**
     * Write a protected file
     *
     * @param string $path    file path, with the .php extension
     * @param string $content content
     *
     * @return bool true on success
     */
    public static function write(string $path, string $content): bool
    {
        return @file_put_contents($path, self::EXIT_LINE . $content, LOCK_EX) !== false;
    }

    /**
     * Read the content of a protected file
     *
     * @param string $path file path
     *
     * @return false|string the content, false when the file is missing, unreadable or not a protected file
     */
    public static function read(string $path)
    {
        if (!is_file($path)) {
            return false;
        }

        $data = @file_get_contents($path);
        if ($data === false || strpos($data, self::EXIT_LINE) !== 0) {
            return false;
        }

        return (string) substr($data, strlen(self::EXIT_LINE));
    }

    /**
     * Create an index that returns nothing in a folder, against directory listing, when the folder has none
     *
     * @param string $dir folder path
     *
     * @return bool true when the folder has an index
     */
    public static function createIndex(string $dir): bool
    {
        if (!is_dir($dir)) {
            return false;
        }

        $path = rtrim($dir, '/\\') . '/' . self::INDEX_FILE_NAME;
        if (file_exists($path)) {
            return true;
        }

        return @file_put_contents($path, self::EXIT_LINE) !== false;
    }
}
