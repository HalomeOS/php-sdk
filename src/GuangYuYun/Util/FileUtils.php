<?php

namespace GuangYuYun\Util;

/**
 * 文件工具类
 */
class FileUtils
{
    const DEFAULT_CHUNK_SIZE = 5 * 1024 * 1024; // 5MB
    const MIN_CHUNK_SIZE = 1024 * 1024; // 1MB
    const MAX_CHUNK_SIZE = 10 * 1024 * 1024; // 10MB

    /**
     * 计算文件的MD5值
     */
    public static function calculateMD5($filePath)
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException("File does not exist: {$filePath}");
        }

        $md5 = md5_file($filePath);
        if ($md5 === false) {
            throw new \RuntimeException("Failed to calculate MD5 for file: {$filePath}");
        }

        return $md5;
    }

    /**
     * 获取最小分片大小
     */
    public static function getMinChunkSize()
    {
        return self::MIN_CHUNK_SIZE;
    }

    /**
     * 验证分片大小是否在有效范围内
     */
    public static function isValidChunkSize($chunkSize)
    {
        return $chunkSize >= self::MIN_CHUNK_SIZE && $chunkSize <= self::MAX_CHUNK_SIZE;
    }

    /**
     * 读取文件分片
     */
    public static function readFileChunk($filePath, $startIndex, $chunkSize)
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException("File does not exist: {$filePath}");
        }

        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            throw new \RuntimeException("Failed to open file: {$filePath}");
        }

        try {
            // 移动到起始位置
            if (fseek($handle, $startIndex) !== 0) {
                throw new \RuntimeException("Failed to seek to position: {$startIndex}");
            }

            // 读取分片数据
            $data = fread($handle, $chunkSize);
            if ($data === false) {
                throw new \RuntimeException("Failed to read file chunk");
            }

            return $data;
        } finally {
            fclose($handle);
        }
    }
}

