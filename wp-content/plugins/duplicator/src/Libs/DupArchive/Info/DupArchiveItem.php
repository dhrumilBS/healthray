<?php

declare(strict_types=1);

namespace Duplicator\Libs\DupArchive\Info;

/**
 * File or folder stored in a DupArchive, as its header describes it
 */
final class DupArchiveItem
{
    private string $relativePath;
    private bool $isDir;
    private int $size;
    private int $offset;

    /**
     * Class constructor
     *
     * @param string $relativePath Path in the archive
     * @param bool   $isDir        True for a folder
     * @param int    $size         File size in bytes, 0 for a folder
     * @param int    $offset       Position of the item header in the archive
     */
    public function __construct(string $relativePath, bool $isDir, int $size, int $offset)
    {
        $this->relativePath = $relativePath;
        $this->isDir        = $isDir;
        $this->size         = $size;
        $this->offset       = $offset;
    }

    /**
     * Path in the archive
     *
     * @return string
     */
    public function getRelativePath(): string
    {
        return $this->relativePath;
    }

    /**
     * True for a folder
     *
     * @return bool
     */
    public function isDir(): bool
    {
        return $this->isDir;
    }

    /**
     * File size in bytes, 0 for a folder
     *
     * @return int
     */
    public function getSize(): int
    {
        return $this->size;
    }

    /**
     * Position of the item header in the archive
     *
     * @return int
     */
    public function getOffset(): int
    {
        return $this->offset;
    }
}
