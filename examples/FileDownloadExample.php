<?php

require_once __DIR__ . '/../vendor/autoload.php';

use GuangYuYun\GuangYuYunClient;
use GuangYuYun\Exception\GuangYuYunException;
use GuangYuYun\Model\FileDownloadResponse;
use GuangYuYun\Util\DownloadUtils;

/**
 * 文件下载使用示例
 */
class FileDownloadExample
{
    /**
     * 基本文件下载示例
     */
    public static function basicFileDownload()
    {
        echo "=== 基本文件下载示例 ===\n";

        $client = new GuangYuYunClient();

        try {
            $fileId = "your_file_id";
            $authToken = "your_auth_token";
            $outputPath = "downloaded_file.zip";

            // 基本下载（支持断点续传）
            $response = $client->downloadFile($fileId, $authToken, $outputPath);

            if ($response->isSuccess()) {
                echo "✓ 文件下载成功!\n";
                echo "文件路径: " . $response->getFilePath() . "\n";
                echo "文件大小: " . DownloadUtils::formatFileSize($response->getTotalSize()) . "\n";
                echo "下载大小: " . DownloadUtils::formatFileSize($response->getDownloadedSize()) . "\n";
                echo "是否完成: " . ($response->isCompleted() ? 'true' : 'false') . "\n";
            } else {
                echo "✗ 文件下载失败: " . $response->getMessage() . "\n";
            }

            // 获取文件大小
            // $fileSize = $client->getFileSize($fileId, $authToken);
            // echo "文件大小: " . DownloadUtils::formatFileSize($fileSize) . "\n";

        } catch (GuangYuYunException $e) {
            echo "✗ 下载错误: " . $e->getMessage() . "\n";
        }

        echo "\n";
    }
}

// 运行示例
if (php_sapi_name() === 'cli') {
    FileDownloadExample::basicFileDownload();
}

