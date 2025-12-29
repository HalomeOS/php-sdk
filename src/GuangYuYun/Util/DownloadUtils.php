<?php

namespace GuangYuYun\Util;

/**
 * 下载工具类
 */
class DownloadUtils
{
    const DEFAULT_CHUNK_SIZE = 1024 * 1024; // 1MB
    const MIN_CHUNK_SIZE = 64 * 1024; // 64KB
    const MAX_CHUNK_SIZE = 10 * 1024 * 1024; // 10MB

    /**
     * 获取默认分片大小
     */
    public static function getDefaultChunkSize()
    {
        return self::DEFAULT_CHUNK_SIZE;
    }

    /**
     * 验证分片大小是否在有效范围内
     */
    public static function isValidChunkSize($chunkSize)
    {
        return $chunkSize >= self::MIN_CHUNK_SIZE && $chunkSize <= self::MAX_CHUNK_SIZE;
    }

    /**
     * 检查文件是否存在
     */
    public static function fileExists($filePath)
    {
        return file_exists($filePath);
    }

    /**
     * 获取文件大小
     */
    public static function getFileSize($filePath)
    {
        if (!file_exists($filePath)) {
            return 0;
        }
        return filesize($filePath);
    }

    /**
     * 创建目录（如果不存在）
     */
    public static function createDirectories($filePath)
    {
        if (empty($filePath)) {
            throw new \RuntimeException("File path cannot be null or empty");
        }

        $dir = dirname($filePath);
        if (!empty($dir) && !is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                throw new \RuntimeException("Failed to create directories for path: {$filePath}");
            }
        }
    }

    /**
     * 将字节数组追加到文件
     */
    public static function appendToFile($filePath, $data)
    {
        if (empty($data)) {
            return; // 空数据不需要写入
        }

        $result = file_put_contents($filePath, $data, FILE_APPEND | LOCK_EX);
        if ($result === false) {
            throw new \RuntimeException("Failed to append data to file: {$filePath}");
        }
    }

    /**
     * 将字节数组写入文件（覆盖模式）
     */
    public static function writeToFile($filePath, $data)
    {
        $result = file_put_contents($filePath, $data === null ? '' : $data, LOCK_EX);
        if ($result === false) {
            throw new \RuntimeException("Failed to write data to file: {$filePath}");
        }
    }

    /**
     * 格式化文件大小
     */
    public static function formatFileSize($bytes)
    {
        if ($bytes < 1024) {
            return $bytes . " B";
        } elseif ($bytes < 1024 * 1024) {
            return sprintf("%.2f KB", $bytes / 1024.0);
        } elseif ($bytes < 1024 * 1024 * 1024) {
            return sprintf("%.2f MB", $bytes / (1024.0 * 1024.0));
        } else {
            return sprintf("%.2f GB", $bytes / (1024.0 * 1024.0 * 1024.0));
        }
    }

    /**
     * 格式化下载速度
     */
    public static function formatSpeed($bytesPerSecond)
    {
        return self::formatFileSize($bytesPerSecond) . "/s";
    }
}

