<?php

declare(strict_types=1);

namespace Duplicator\Libs\DupArchive;

use Duplicator\Libs\DupArchive\Headers\DupArchiveDirectoryHeader;
use Duplicator\Libs\DupArchive\Headers\DupArchiveFileHeader;
use Duplicator\Libs\DupArchive\Headers\DupArchiveGlobHeader;
use Duplicator\Libs\DupArchive\Headers\DupArchiveHeader;
use Duplicator\Libs\DupArchive\Info\DupArchiveItem;
use Exception;
use Generator;

/**
 * Reads a DupArchive through one open handle: lists its items and copies the content of its files
 */
final class DupArchiveReader extends DupArchive
{
    /** @var resource */
    private $handle;
    private string $path;
    private DupArchiveHeader $header;
    /**
     * Position of the first item, after the archive header
     */
    private int $firstItemOffset;

    /**
     * Open the archive and check its password
     *
     * @param string $path     Archive path
     * @param string $password Archive password, empty for an archive that isn't encrypted
     *
     * @throws Exception When the archive can't be read or the password is wrong, with an EXCEPTION_CODE_* code
     */
    public function __construct(string $path, string $password)
    {
        if (!is_file($path)) {
            throw new Exception('Archive file doesn\'t exist', self::EXCEPTION_CODE_FILE_DONT_EXISTS);
        }
        if (($handle = fopen($path, 'rb')) === false) {
            throw new Exception('Can\'t open archive file', self::EXCEPTION_CODE_OPEN_ERROR);
        }

        try {
            $this->header = (new DupArchiveHeader())->readFromArchive($handle, $password);
        } catch (Exception $e) {
            fclose($handle);
            throw $e;
        }

        $this->handle          = $handle;
        $this->path            = $path;
        $this->firstItemOffset = (int) ftell($handle);
    }

    /**
     * Close the archive
     */
    public function __destruct()
    {
        if (is_resource($this->handle)) {
            fclose($this->handle);
        }
    }

    /**
     * Archive header: version, flags and password
     *
     * @return DupArchiveHeader
     */
    public function getHeader(): DupArchiveHeader
    {
        return $this->header;
    }

    /**
     * Position of the files the build adds after the site files, the installer first; 0 when the archive index doesn't record it
     *
     * @return int
     */
    public function getExtraFilesOffset(): int
    {
        return (int) self::getExtraOffset($this->path, $this->header->getPassword());
    }

    /**
     * Items in archive order, without the archive index
     *
     * @param int $offset Position of an item header to start from, 0 for the first item
     *
     * @return Generator<int, DupArchiveItem>
     */
    public function getItems(int $offset = 0): Generator
    {
        $position = max($offset, $this->firstItemOffset);
        while (true) {
            // The caller can read a file between two items
            $this->seek($position);
            switch (self::getNextHeaderType($this->handle)) {
                case self::HEADER_TYPE_NONE:
                    return;
                case self::HEADER_TYPE_DIR:
                    $directoryHeader = (new DupArchiveDirectoryHeader($this->header))->readFromArchive($this->handle, true);
                    if ($directoryHeader === false) {
                        throw new Exception('Can\'t read the folder header at ' . $position, self::EXCEPTION_CODE_EXTRACT_ERROR);
                    }
                    $item = new DupArchiveItem($directoryHeader->relativePath, true, 0, $position);
                    break;
                case self::HEADER_TYPE_FILE:
                    $fileHeader = $this->readFileHeader(true);
                    $item       = new DupArchiveItem($fileHeader->relativePath, false, $fileHeader->fileSize, $position);
                    break;
                default:
                    throw new Exception('Unexpected header at ' . $position, self::EXCEPTION_CODE_INVALID_MARKER);
            }
            $position = (int) ftell($this->handle);

            if ($item->getRelativePath() !== self::INDEX_FILE_NAME) {
                yield $item;
            }
        }
    }

    /**
     * Write the content of a file item to a stream, checking each block against its hash
     *
     * @param int      $offset Position of the file header, as getItems() gives it
     * @param resource $stream Stream to write to
     *
     * @return void
     */
    public function copyFileTo(int $offset, $stream): void
    {
        $this->seek($offset);
        if (self::getNextHeaderType($this->handle) !== self::HEADER_TYPE_FILE) {
            throw new Exception('No file header at ' . $offset, self::EXCEPTION_CODE_INVALID_PARAM);
        }

        $fileHeader = $this->readFileHeader(false);
        $globHeader = new DupArchiveGlobHeader($fileHeader);
        $copied     = 0;
        while ($copied < $fileHeader->fileSize) {
            $globHeader->readFromArchive($this->handle);
            $content = $globHeader->readContent($this->handle, true);
            if (strlen($content) === 0) {
                throw new Exception('Empty data block in ' . $fileHeader->relativePath, self::EXCEPTION_CODE_EXTRACT_ERROR);
            }
            if (fwrite($stream, $content) !== strlen($content)) {
                throw new Exception('Can\'t write the content of ' . $fileHeader->relativePath, self::EXCEPTION_CODE_EXTRACT_ERROR);
            }
            $copied += strlen($content);
        }
    }

    /**
     * Read the file header the handle is on, after its marker
     *
     * @param bool $skipContent If true move the handle past the file content
     *
     * @return DupArchiveFileHeader
     */
    private function readFileHeader(bool $skipContent): DupArchiveFileHeader
    {
        $fileHeader = (new DupArchiveFileHeader($this->header))->readFromArchive($this->handle, $skipContent, true);
        if ($fileHeader === false) {
            throw new Exception('Can\'t read the file header', self::EXCEPTION_CODE_EXTRACT_ERROR);
        }
        return $fileHeader;
    }

    /**
     * Move the handle to a position
     *
     * @param int $position Position in the archive
     *
     * @return void
     */
    private function seek(int $position): void
    {
        if (fseek($this->handle, $position, SEEK_SET) !== 0) {
            throw new Exception('Can\'t move to position ' . $position . ' of the archive', self::EXCEPTION_CODE_EXTRACT_ERROR);
        }
    }
}
