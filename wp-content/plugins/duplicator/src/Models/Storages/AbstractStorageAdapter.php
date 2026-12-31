<?php

namespace Duplicator\Models\Storages;

use Duplicator\Core\Exceptions\DupliException;
use Duplicator\Libs\Snap\SnapIO;
use Duplicator\Utils\Logging\DupLog;
use Throwable;
use VendorDuplicator\GuzzleHttp\Exception\ConnectException;
use VendorDuplicator\GuzzleHttp\Exception\RequestException;

abstract class AbstractStorageAdapter
{
    const MAX_CACHE_SIZE = 1000;

    /** @var array<string,StoragePathInfo> */
    private $infosCache = [];
    /** @var bool|null */
    private $isValidCache;
    /** @var string */
    private $invalidErrorMsgCache = '';
    /** @var string */
    private $lastError = '';
    /** @var ?DupliException */
    private $lastFailure;

    /**
     * Add cache info
     *
     * @param string          $path archive item path
     * @param StoragePathInfo $info archive item info
     *
     * @return void
     */
    private function addCacheInfo(string $path, StoragePathInfo $info): void
    {
        $path = self::normalizePath($path);
        // Remove old cache if exists to put new cache at the end of array
        $this->removeCacheInfo($path);
        $this->infosCache[$path] = $info;
        if (count($this->infosCache) > self::MAX_CACHE_SIZE) {
            array_shift($this->infosCache);
        }
    }

    /**
     * Remove cache info by path
     *
     * @param string $path archive item path
     *
     * @return void
     */
    private function removeCacheInfo(string $path): void
    {
        $path = self::normalizePath($path);
        unset($this->infosCache[$path]);
    }

    /**
     * Get cache info
     *
     * @param string $path archive item path
     *
     * @return ?StoragePathInfo
     */
    private function getCacheInfo(string $path): ?StoragePathInfo
    {
        $path = self::normalizePath($path);
        return $this->infosCache[$path] ?? null;
    }

    /**
     * Add nested dir info to cache
     *
     * @param string $path archive item path
     *
     * @return void
     */
    private function addNestedCreatedDirInfo(string $path): void
    {
        $path = SnapIO::normalizePath($path);
        $path = ltrim(SnapIO::untrailingslashit($path), '/');
        if ($path === '' || $path === '.' || $path === '..') {
            return;
        }
        $this->addCacheInfo($path, $this->generateCreateDirInfo($path));
        if (($pos = strrpos($path, '/')) !== false) {
            $this->addNestedCreatedDirInfo(substr($path, 0, $pos));
        }
    }

    /**
     * Get list of cached paths
     *
     * @param bool $exists If true, return only existing paths, if false return all cached paths
     * @param bool $dirs   If true, return directories, if false exclude directories
     * @param bool $files  If true, return files, if false exclude files
     *
     * @return string[]
     */
    protected function getCachedPaths(bool $exists = true, bool $dirs = true, bool $files = true): array
    {
        $paths = [];
        foreach ($this->infosCache as $path => $info) {
            if ($exists && !$info->exists) {
                continue;
            }
            if ($dirs && !$info->isDir) {
                continue;
            }
            if ($files && $info->isDir) {
                continue;
            }
            $paths[] = $path;
        }
        return $paths;
    }

    /**
     * Get list of cache childs of relative path
     *
     * @param string $path   Relative storage path to check
     * @param bool   $exists If true, return only existing paths, if false return all cached paths
     * @param bool   $dirs   If true, return directories, if false exclude directories
     * @param bool   $files  If true, return files, if false exclude files
     *
     * @return string[]
     */
    protected function getCachedChilds(string $path, bool $exists = true, bool $dirs = true, bool $files = true): array
    {
        $path        = '/' . self::normalizePath($path);
        $cachedPaths = [];
        foreach ($this->infosCache as $cachedPath => $info) {
            if ($exists && !$info->exists) {
                continue;
            }
            if ($dirs && !$info->isDir) {
                continue;
            }
            if ($files && $info->isDir) {
                continue;
            }
            if (!SnapIO::isChildPath('/' . $cachedPath, $path, false, false)) {
                continue;
            }
            $cachedPaths[] = $cachedPath;
        }
        return $cachedPaths;
    }

    /**
     * Generate info on create dir, this method is extendable by child classes if StoragePathInfo is extended.
     *
     * @param string $path Dir path
     *
     * @return StoragePathInfo
     */
    protected function generateCreateDirInfo(string $path): StoragePathInfo
    {
        $info           = new StoragePathInfo();
        $info->path     = $path;
        $info->exists   = true;
        $info->isDir    = true;
        $info->size     = 0;
        $info->created  = time();
        $info->modified = time();
        return $info;
    }

    /**
     * Generate info on delete item, this method is extendable by child classes if StoragePathInfo is extended.
     *
     * @param string $path Item path
     *
     * @return StoragePathInfo
     */
    protected function generateDeleteInfo(string $path): StoragePathInfo
    {
        $info           = new StoragePathInfo();
        $info->path     = $path;
        $info->exists   = false;
        $info->isDir    = false;
        $info->size     = 0;
        $info->created  = 0;
        $info->modified = 0;
        return $info;
    }

    /**
     * Initialize the storage on creation.
     *
     * @param string $errorMsg The error message if storage is invalid.
     *
     * @return bool true on success or false on failure.
     */
    abstract public function initialize(&$errorMsg = ''): bool;

    /**
     * Destroy the storage on deletion.
     *
     * @return bool true on success or false on failure.
     */
    abstract public function destroy(): bool;

    /**
     * Get the reason the last failed storage operation recorded.
     *
     * @return string
     */
    final public function getLastError(): string
    {
        return $this->lastError;
    }

    /**
     * Clear the last recorded error and failure. Adapters are cached on the entity, so
     * consumers that read them across calls should reset first.
     *
     * @return void
     */
    final public function clearLastError(): void
    {
        $this->lastError   = '';
        $this->lastFailure = null;
    }

    /**
     * Get the classified failure of the last storage operation, null when it did not fail by raising an exception.
     * Each operation that records failures resets it first, so it never belongs to an earlier operation.
     *
     * @return ?DupliException
     */
    final public function getLastFailure(): ?DupliException
    {
        return $this->lastFailure;
    }

    /**
     * Turn a failure raised by a storage operation into a classified failure.
     * A DupliException already carries its code and passes unchanged; any other failure,
     * such as an exception of the storage SDK, gets the class the adapter recognizes and keeps
     * its message without the URLs it quotes; when it was raised inside the SDK, its location is
     * the adapter call that reached it.
     *
     * @param Throwable $failure The failure the operation raised
     *
     * @return DupliException
     */
    final public function normalizeFailure(Throwable $failure): DupliException
    {
        if ($failure instanceof DupliException) {
            // Raised by the adapter itself: it carries its code, and gets here the same user message and
            // the same URL removal as a failure of the SDK
            $code = (int) $failure->getCode();

            return $failure->complete(
                self::failureUserMessage($code, self::redactUrls($this->describeFailure($failure))),
                self::redactUrls($failure->getMessage())
            );
        }

        $code = $this->classifyFailure($failure);

        return DupliException::fromThrowable(
            $failure,
            $code,
            self::failureUserMessage($code, self::redactUrls($this->describeFailure($failure))),
            true,
            self::redactUrls($failure->getMessage())
        );
    }

    /**
     * Remove the URLs from the text of a failure. The URL of a storage request can carry a session
     * or a signature that grants access by itself, and SDK messages quote it: it must reach neither
     * the log nor the user.
     *
     * @param string $text Text of a failure
     *
     * @return string
     */
    private static function redactUrls(string $text): string
    {
        return (string) preg_replace('#https?://[^\s\'"<>`]+#i', '<url>', $text);
    }

    /**
     * Class of a failure raised by the storage: one of the DupliException::CODE_STORAGE_* codes.
     * Adapters override it to read the errors of their storage; a failure they don't
     * recognize keeps the generic class, which is tried again.
     *
     * @param Throwable $failure The failure the operation raised
     *
     * @return int
     */
    protected function classifyFailure(Throwable $failure): int
    {
        return DupliException::CODE_STORAGE_TRANSFER_FAILED;
    }

    /**
     * The error in the text the storage gave, shown to the user.
     *
     * @param Throwable $failure The failure the operation raised
     *
     * @return string
     */
    protected function describeFailure(Throwable $failure): string
    {
        $message = $failure->getMessage();
        $message = trim(substr($message, 0, strcspn($message, "\r\n")));

        return strlen($message) > 300 ? substr($message, 0, 300) . '...' : $message;
    }

    /**
     * Class of a failed request made through the bundled HTTP client, or null when the failure is not one.
     * A response that says not found is left to the adapter: only the adapter knows whether the missing
     * thing is the destination or just a file.
     *
     * @param Throwable $failure The failure the operation raised
     *
     * @return ?int One of the DupliException::CODE_STORAGE_* codes
     */
    protected static function classifyHttpFailure(Throwable $failure): ?int
    {
        if ($failure instanceof ConnectException) {
            return DupliException::CODE_STORAGE_NETWORK;
        }

        if (!$failure instanceof RequestException) {
            return null;
        }

        if (($response = $failure->getResponse()) === null) {
            return DupliException::CODE_STORAGE_NETWORK;
        }

        $status = $response->getStatusCode();

        return self::classifyHttpStatus($status);
    }

    /**
     * True when a later try can't fix a failure of this class until the user changes something:
     * the transfer fails without retry.
     *
     * @param int $code Failure code
     *
     * @return bool
     */
    final public static function isPermanentFailureCode(int $code): bool
    {
        return in_array(
            $code,
            [
                DupliException::CODE_STORAGE_TRANSFER_ABORTED,
                DupliException::CODE_STORAGE_AUTH,
                DupliException::CODE_STORAGE_NOT_FOUND,
                DupliException::CODE_STORAGE_QUOTA,
            ],
            true
        );
    }

    /**
     * Message for the user: the guidance of the class of the failure, followed by the error the storage gave.
     *
     * @param int    $code           Failure code
     * @param string $storageMessage The error in the text the storage gave
     *
     * @return string Empty when the class has no guidance and the storage gave no error
     */
    final public static function failureUserMessage(int $code, string $storageMessage = ''): string
    {
        switch ($code) {
            case DupliException::CODE_STORAGE_AUTH:
                $guidance = __('The storage rejected the credentials or the permissions of the account. Check the storage settings.', 'duplicator');
                break;
            case DupliException::CODE_STORAGE_NOT_FOUND:
                $guidance = __('The destination does not exist on the storage. Check the bucket or folder in the storage settings.', 'duplicator');
                break;
            case DupliException::CODE_STORAGE_QUOTA:
                $guidance = __('The storage has no space left. Free up space on the storage or increase its quota.', 'duplicator');
                break;
            case DupliException::CODE_STORAGE_NETWORK:
                $guidance = __('The connection to the storage failed or timed out.', 'duplicator');
                break;
            case DupliException::CODE_STORAGE_RATE_LIMIT:
                $guidance = __('The storage is limiting the requests of this account. Try again later.', 'duplicator');
                break;
            case DupliException::CODE_STORAGE_REMOTE_ERROR:
                $guidance = __('The storage reported an internal error. Try again later.', 'duplicator');
                break;
            case DupliException::CODE_STORAGE_LOCAL_IO:
                $guidance = __('A Backup file on this site could not be read or written.', 'duplicator');
                break;
            default:
                $guidance = '';
        }

        if ($storageMessage === '') {
            return $guidance;
        }

        /* translators: %s: error message returned by the storage provider */
        $response = sprintf(__('Storage response: %s', 'duplicator'), $storageMessage);

        return $guidance === '' ? $response : $guidance . ' ' . $response;
    }

    /**
     * Class of a failed HTTP request to a storage, by its status code.
     * A not found status keeps the generic class: only the adapter knows whether the missing thing is the destination.
     *
     * @param int $status HTTP status code, 0 when the request got no response
     *
     * @return int One of the DupliException::CODE_STORAGE_* codes
     */
    protected static function classifyHttpStatus(int $status): int
    {
        switch (true) {
            case $status === 0 || $status === 408:
                return DupliException::CODE_STORAGE_NETWORK;
            case $status === 401 || $status === 403:
                return DupliException::CODE_STORAGE_AUTH;
            case $status === 429:
                return DupliException::CODE_STORAGE_RATE_LIMIT;
            case $status === 507:
                return DupliException::CODE_STORAGE_QUOTA;
            case $status >= 500:
                return DupliException::CODE_STORAGE_REMOTE_ERROR;
            default:
                return DupliException::CODE_STORAGE_TRANSFER_FAILED;
        }
    }

    /**
     * Common exit of an operation that raised an exception: the callers of
     * these operations expect a failure value, so the classified failure is recorded and
     * announced instead of being raised.
     *
     * @param string    $operation Name of the failed operation
     * @param Throwable $failure   The failure the operation raised
     *
     * @return void
     */
    private function operationFailed(string $operation, Throwable $failure): void
    {
        if ($failure instanceof DupliException && $failure->getCode() === DupliException::CODE_STORAGE_UNSUPPORTED) {
            // An operation the storage does not have is a defect of the caller, not a failure to report as a value
            throw $failure;
        }

        $this->lastFailure = $this->normalizeFailure($failure);
        $this->lastError   = $this->lastFailure->getUserMessage();

        DupLog::infoTraceException($this->lastFailure, "Storage operation failed: {$operation}");

        /**
         * A storage operation failed by raising an exception.
         *
         * @param AbstractStorageAdapter $adapter   The adapter of the storage
         * @param string                 $operation Name of the failed operation
         * @param DupliException         $failure   The classified failure
         */
        do_action('duplicator_storage_operation_failed', $this, $operation, $this->lastFailure);
    }

    /**
     * Record the reason a real* method failed when it returns a failure value without raising.
     * A failure of the storage is raised, not caught: this only adds a reason to a plain failure value.
     *
     * @param string $message Error message from the caught exception
     *
     * @return void
     */
    protected function setLastError(string $message): void
    {
        $this->lastError = $message;
    }

    /**
     * Check if storage is valid and ready to use.
     *
     * @param ?string $errorMsg The error message if storage is invalid.
     * @param bool    $force    Force the storage to be revalidated
     *
     * @return bool
     */
    final public function isValid(?string &$errorMsg = '', bool $force = false): bool
    {
        if ($this->isValidCache === null || $force) {
            $this->invalidErrorMsgCache = '';
            $this->lastFailure          = null;
            try {
                $this->isValidCache = $this->realIsValid($this->invalidErrorMsgCache);
            } catch (Throwable $e) {
                $this->operationFailed('validate', $e);
                $this->invalidErrorMsgCache = $this->lastError;
                $this->isValidCache         = false;
            }
        }

        if ($this->isValidCache === false) {
            $errorMsg = $this->invalidErrorMsgCache;
        }

        return $this->isValidCache;
    }

    /**
     * Check if storage is valid and ready to use.
     *
     * @param string $errorMsg The error message if storage is invalid.
     *
     * @return bool
     */
    abstract protected function realIsValid(string &$errorMsg = ''): bool;

    /**
     * Get file content.
     *
     * @param string $path The path to file.
     *
     * @return string|false The content of file or false on failure.
     */
    final public function getFileContent(string $path)
    {
        $this->lastFailure = null;
        try {
            return $this->realGetFileContent($path);
        } catch (Throwable $e) {
            $this->operationFailed('get_file_content', $e);
            return false;
        }
    }

    /**
     * Get file content, letting the failure of the storage rise.
     *
     * @param string $path The path to file.
     *
     * @return string|false The content of file, false when the path is not a file of the storage.
     */
    abstract protected function realGetFileContent(string $path);

    /**
     * Get the list of files and directories inside the specified path.
     *
     * @param string $path    Relative storage path, if empty, scan root path.
     * @param bool   $files   If true, add files to the list. Default to true.
     * @param bool   $folders If true, add folders to the list. Default to true.
     *
     * @return string[] The list of files and directories, empty array if path is invalid or on failure.
     */
    final public function scanDir(string $path, bool $files = true, bool $folders = true): array
    {
        $this->lastFailure = null;
        try {
            return $this->realScanDir($path, $files, $folders);
        } catch (Throwable $e) {
            $this->operationFailed('scan_dir', $e);
            return [];
        }
    }

    /**
     * Get the list of files and directories inside the specified path, letting the failure of the storage rise.
     *
     * @param string $path    Relative storage path, if empty, scan root path.
     * @param bool   $files   If true, add files to the list. Default to true.
     * @param bool   $folders If true, add folders to the list. Default to true.
     *
     * @return string[] The list of files and directories, empty array if the path does not exist.
     */
    abstract protected function realScanDir(string $path, bool $files = true, bool $folders = true): array;

    /**
     * Check if directory is empty.
     * A folder whose content cannot be read is never empty, so a failure never makes it safe to delete.
     *
     * @param string   $path    The folder path
     * @param string[] $filters Filters to exclude files and folders from the check, if start and end with /, use regex.
     *
     * @return bool True is ok, false otherwise or on failure
     */
    final public function isDirEmpty(string $path, array $filters = []): bool
    {
        $this->lastFailure = null;
        try {
            return $this->realIsDirEmpty($path, $filters);
        } catch (Throwable $e) {
            $this->operationFailed('is_dir_empty', $e);
            return false;
        }
    }

    /**
     * Check if directory is empty, letting the failure of the storage rise.
     *
     * @param string   $path    The folder path
     * @param string[] $filters Filters to exclude files and folders from the check, if start and end with /, use regex.
     *
     * @return bool True is ok, false otherwise
     */
    abstract protected function realIsDirEmpty(string $path, array $filters = []): bool;

    /**
     * Get path info and cache it, is path not exists return path info with exists property set to false.
     *
     * @param string $path Relative storage path, if empty, return root path info.
     *
     * @return StoragePathInfo|false The path info or false on error.
     */
    final public function getPathInfo(string $path)
    {
        $this->lastFailure = null;
        try {
            return $this->pathInfoRaising($path);
        } catch (Throwable $e) {
            $this->operationFailed('path_info', $e);
            return false;
        }
    }

    /**
     * Get path info and cache it, letting the failure of the storage rise.
     * For the copy methods, which raise their failures: every other caller uses getPathInfo().
     *
     * @param string $path Relative storage path, if empty, return root path info.
     *
     * @return StoragePathInfo|false The path info or false on error.
     */
    final protected function pathInfoRaising(string $path)
    {
        $path = self::normalizePath($path);
        if (($cache = $this->getCacheInfo($path)) !== null) {
            return $cache;
        }

        $info = $this->getRealPathInfo($path);

        if ($info instanceof StoragePathInfo) {
            // Cache only if valid info
            $this->addCacheInfo($path, $info);
        }

        return $info;
    }

    /**
     * Check if path exists, letting the failure of the storage rise.
     *
     * @param string $path Relative storage path
     *
     * @return bool
     */
    final protected function existsRaising(string $path): bool
    {
        $info = $this->pathInfoRaising($path);
        return ($info instanceof StoragePathInfo && $info->exists);
    }

    /**
     * Check if path is a file, letting the failure of the storage rise.
     *
     * @param string $path Relative storage path
     *
     * @return bool
     */
    final protected function isFileRaising(string $path): bool
    {
        $info = $this->pathInfoRaising($path);
        return ($info instanceof StoragePathInfo && $info->exists && !$info->isDir);
    }

    /**
     * Check if path is a directory, letting the failure of the storage rise.
     *
     * @param string $path Relative storage path
     *
     * @return bool
     */
    final protected function isDirRaising(string $path): bool
    {
        $info = $this->pathInfoRaising($path);
        return ($info instanceof StoragePathInfo && $info->exists && $info->isDir);
    }

    /**
     * Normalize path, remove trailing slashes and convert slashes to system separator.
     *
     * @param string $path Path to normalize
     *
     * @return string Normalized path
     */
    private static function normalizePath(string $path): string
    {
        $path = ltrim(SnapIO::safePathUntrailingslashit($path), '/');
        if (in_array($path, ['', '.', '..'])) {
            $path = '';
        }
        return $path;
    }

    /**
     * Get path info and cache it, is path not exists return path info with exists property set to false.
     *
     * @param string $path Relative storage path, if empty, return root path info.
     *
     * @return StoragePathInfo|false The path info or false on error.
     */
    abstract protected function getRealPathInfo(string $path);

    /**
     * Path dir or file exists.
     *
     * @param string $path The path to check. If empty, check root path.
     *
     * @return bool
     */
    final public function exists(string $path): bool
    {
        $info = $this->getPathInfo($path);
        return ($info instanceof StoragePathInfo && $info->exists);
    }

    /**
     * Check if path exists and is a file.
     *
     * @param string|null $path The path to check. Null is tolerated defensively and returns false.
     *
     * @return bool
     */
    final public function isFile(?string $path): bool
    {
        if ($path === null) {
            DupLog::infoTrace('isFile() called with null path, caller: ' . wp_debug_backtrace_summary());
            return false;
        }
        $info = $this->getPathInfo($path);
        return ($info instanceof StoragePathInfo && $info->exists && !$info->isDir);
    }

    /**
     * Get file size.
     *
     * @param string $path The path to check.
     *
     * @return int|false The file size or false if path not exists or is not a file.
     */
    final public function fileSize(string $path)
    {
        $info = $this->getPathInfo($path);
        return ($info instanceof StoragePathInfo && $info->exists && !$info->isDir) ? $info->size : false;
    }

    /**
     * Check if path exists and is a directory.
     *
     * @param string $path The path to check. If empty, check root path.
     *
     * @return bool
     */
    final public function isDir(string $path): bool
    {
        $info = $this->getPathInfo($path);
        return ($info instanceof StoragePathInfo && $info->exists && $info->isDir);
    }

    /**
     * Delete reletative path from storage root.
     * Delete item isn't removed from cache, but cache info is updated.
     *
     * @param string $path      The path to delete. (Accepts directories and files)
     * @param bool   $recursive Allows the deletion of nested directories specified in the pathname. Default to false.
     *
     * @return bool true on success or false on failure.
     */
    final public function delete(string $path, bool $recursive = false): bool
    {
        $this->lastFailure = null;
        try {
            return $this->deleteRaising($path, $recursive);
        } catch (Throwable $e) {
            $this->operationFailed('delete', $e);
            return false;
        }
    }

    /**
     * Delete a path, letting the failure of the storage rise.
     * For the copy methods, which raise their failures: every other caller uses delete().
     *
     * @param string $path      The path to delete. (Accepts directories and files)
     * @param bool   $recursive Allows the deletion of nested directories specified in the pathname. Default to false.
     *
     * @return bool true on success, false when the storage reported a failure without raising one.
     */
    final protected function deleteRaising(string $path, bool $recursive = false): bool
    {
        if (($result = $this->realDelete($path, $recursive)) === true) {
            if ($recursive) {
                foreach ($this->infosCache as $cachePath => $cacheInfo) {
                    if (SnapIO::isChildPath($cachePath, $path, false, false)) {
                        $this->addCacheInfo($cachePath, $this->generateDeleteInfo($cachePath));
                    }
                }
            }
            $this->addCacheInfo($path, $this->generateDeleteInfo($path));
        }
        return $result;
    }

    /**
     * Delete relative path from storage root.
     *
     * @param string $path      The path to delete. (Accepts directories and files)
     * @param bool   $recursive Allows the deletion of nested directories specified in the pathname. Default to false.
     *
     * @return bool true on success or false on failure.
     */
    abstract protected function realDelete(string $path, bool $recursive = false): bool;

    /**
     * Create the directory specified by pathname, recursively if necessary.
     *
     * @param string $path The directory path.
     *
     * @return bool true on success or false on failure.
     */
    final public function createDir(string $path): bool
    {
        $this->lastFailure = null;
        try {
            return $this->createDirRaising($path);
        } catch (Throwable $e) {
            $this->operationFailed('create_dir', $e);
            return false;
        }
    }

    /**
     * Create a directory, letting the failure of the storage rise.
     * For the copy methods, which raise their failures: every other caller uses createDir().
     *
     * @param string $path The directory path.
     *
     * @return bool true on success, false when the storage reported a failure without raising one.
     */
    final protected function createDirRaising(string $path): bool
    {
        if (($result = $this->realCreateDir($path)) === true) {
            $this->addNestedCreatedDirInfo(dirname($path));
            $this->addCacheInfo($path, $this->generateCreateDirInfo($path));
        }
        return $result;
    }

    /**
     * Create the directory specified by pathname, recursively if necessary.
     *
     * @param string $path The directory path.
     *
     * @return bool true on success or false on failure.
     */
    abstract protected function realCreateDir(string $path): bool;

    /**
     * Create file with content.
     *
     * @param string $path    The path to file.
     * @param string $content The content of file.
     *
     * @return false|int The number of bytes that were written to the file, or false on failure.
     */
    final public function createFile(string $path, string $content)
    {
        $this->lastFailure = null;
        try {
            return $this->createFileRaising($path, $content);
        } catch (Throwable $e) {
            $this->operationFailed('create_file', $e);
            return false;
        }
    }

    /**
     * Create file with content, letting the failure of the storage rise.
     * For the copy methods, which raise their failures: every other caller uses createFile().
     *
     * @param string $path    The path to file.
     * @param string $content The content of file.
     *
     * @return false|int The number of bytes that were written to the file, or false when the storage
     *                   reported a failure without raising one.
     */
    final protected function createFileRaising(string $path, string $content)
    {
        if (($result = $this->realCreateFile($path, $content)) !== false) {
            $this->addNestedCreatedDirInfo(dirname($path));
            $this->removeCacheInfo($path);
        }
        return $result;
    }

    /**
     * Prepare the local file a download writes to: its folder exists, a new download starts from
     * an empty place and a continued one finds the part already downloaded.
     *
     * @param string     $destFile The destination local file full path
     * @param int<0,max> $offset   The offset the download starts from
     * @param string     $label    Name of the storage, for the message of the failure
     *
     * @return void
     */
    final protected function prepareLocalDestination(string $destFile, int $offset, string $label): void
    {
        if (SnapIO::callWithPhpErrorCapture(static fn() => wp_mkdir_p(dirname($destFile))) == false) {
            throw DupliException::fromLastError(
                "{$label} download: the destination folder cannot be created.",
                DupliException::CODE_STORAGE_LOCAL_IO
            );
        }

        if ($offset === 0 && file_exists($destFile) && SnapIO::callWithPhpErrorCapture(static fn() => unlink($destFile)) === false) {
            throw DupliException::fromLastError(
                "{$label} download: the existing destination file cannot be removed.",
                DupliException::CODE_STORAGE_LOCAL_IO
            );
        }

        if ($offset > 0 && !file_exists($destFile)) {
            throw new DupliException(
                "{$label} download: the partial destination file of a continued download is missing.",
                DupliException::CODE_STORAGE_LOCAL_IO
            );
        }
    }

    /**
     * Create file with content.
     *
     * @param string $path    The path to file.
     * @param string $content The content of file.
     *
     * @return false|int The number of bytes that were written to the file, or false on failure.
     */
    abstract protected function realCreateFile(string $path, string $content);

    /**
     * Move and/or rename a file or directory.
     *
     * @param string $oldPath Relative storage path
     * @param string $newPath Relative storage path
     *
     * @return bool true on success or false on failure.
     */
    final public function move(string $oldPath, string $newPath): bool
    {
        $moveDir           = $this->isDir($oldPath);
        $this->lastFailure = null;
        try {
            $result = $this->realMove($oldPath, $newPath);
        } catch (Throwable $e) {
            $this->operationFailed('move', $e);
            $result = false;
        }

        if ($result === true) {
            $this->addCacheInfo($oldPath, $this->generateDeleteInfo($oldPath));
            if ($moveDir) {
                $this->addCacheInfo($newPath, $this->generateCreateDirInfo($newPath));
            } else {
                $this->removeCacheInfo($oldPath);
            }
        }
        return $result;
    }

    /**
     * Move and/or rename a file or directory.
     *
     * @param string $oldPath Relative storage path
     * @param string $newPath Relative storage path
     *
     * @return bool true on success or false on failure.
     */
    abstract protected function realMove(string $oldPath, string $newPath): bool;

    /**
     * Copy local file to storage, partial copy is supported.
     * If destination file exists, it will be overwritten.
     *
     * @param string              $sourceFile       The source file full path
     * @param string              $storageFile      Storage destination path
     * @param int<0,max>          $offset           The offset where the data starts.
     * @param int                 $length           The maximum number of bytes read. Default to -1 (read all the remaining buffer).
     * @param int                 $timeout          The timeout for the copy operation in microseconds. Default to 0 (no timeout).
     * @param array<string,mixed> $extraData        Extra data to pass to copy function and updated during copy.
     *                                              This data is intended to be per-file and may be reset
     *                                              between files.
     * @param array<string,mixed> $generalExtraData Extra data to pass to copy function that persists across files
     *                                              during the entire transfer operation.
     *
     * @return false|int The number of bytes that were written to the file, or false when the chunk must be tried again. A failure is raised, not returned.
     */
    public function copyToStorage(
        string $sourceFile,
        string $storageFile,
        int $offset = 0,
        int $length = -1,
        int $timeout = 0,
        array &$extraData = [],
        array &$generalExtraData = []
    ) {
        if (($result = $this->realCopyToStorage($sourceFile, $storageFile, $offset, $length, $timeout, $extraData, $generalExtraData)) !== false) {
            if ($offset === 0) {
                // Remove cache at beginning of copy
                $this->removeCacheInfo($storageFile);
            }
            if (($offset + $result) >= filesize($sourceFile)) {
                // Validate file size at end of copy
                $this->removeCacheInfo($storageFile);
                if (
                    $this->fileSize($storageFile) === false ||
                    $this->fileSize($storageFile) !== filesize($sourceFile)
                ) {
                    throw new DupliException('The size of the uploaded file does not match the source file.', DupliException::CODE_STORAGE_TRANSFER_FAILED);
                }
            }
        }
        return $result;
    }

    /**
     * Copy local file to storage, partial copy is supported.
     * If destination file exists, it will be overwritten.
     * If offset is less than the destination file size, the file will be truncated.
     *
     * @param string              $sourceFile       The source file full path
     * @param string              $storageFile      Storage destination path
     * @param int<0,max>          $offset           The offset where the data starts.
     * @param int                 $length           The maximum number of bytes read. Default to -1 (read all the remaining buffer).
     * @param int                 $timeout          The timeout for the copy operation in microseconds. Default to 0 (no timeout).
     * @param array<string,mixed> $extraData        Extra data to pass to copy function and updated during copy.
     *                                              This data is intended to be per-file and may be reset
     *                                              between files.
     * @param array<string,mixed> $generalExtraData Extra data to pass to copy function that persists across files
     *                                              during the entire transfer operation.
     *
     * @return false|int The number of bytes that were written to the file, or false when the chunk must be tried again. A failure is raised, not returned.
     */
    abstract protected function realCopyToStorage(
        string $sourceFile,
        string $storageFile,
        int $offset = 0,
        int $length = -1,
        int $timeout = 0,
        array &$extraData = [],
        array &$generalExtraData = []
    );
    /**
     * Copy storage file to local file, partial copy is supported.
     * If destination file exists, it will be overwritten.
     * If offset is less than the destination file size, the file will be truncated.
     *
     * @param string              $storageFile      The storage file path
     * @param string              $destFile         The destination local file full path
     * @param int<0,max>          $offset           The offset where the data starts.
     * @param int                 $length           The maximum number of bytes read. Default to -1 (read all the remaining buffer).
     * @param int                 $timeout          The timeout for the copy operation in microseconds. Default to 0 (no timeout).
     * @param array<string,mixed> $extraData        Extra data to pass to copy function and updated during copy.
     *                                              This data is intended to be per-file and may be reset
     *                                              between files.
     * @param array<string,mixed> $generalExtraData Extra data to pass to copy function that persists across files
     *                                              during the entire transfer operation.
     *
     * @return false|int The number of bytes that were written to the file, or false when the chunk must be tried again. A failure is raised, not returned.
     */
    abstract public function copyFromStorage(
        string $storageFile,
        string $destFile,
        int $offset = 0,
        int $length = -1,
        int $timeout = 0,
        array &$extraData = [],
        array &$generalExtraData = []
    );
}
