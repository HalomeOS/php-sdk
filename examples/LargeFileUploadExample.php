<?php

require_once __DIR__ . '/../vendor/autoload.php';

use GuangYuYun\GuangYuYunClient;
use GuangYuYun\Exception\GuangYuYunException;
use GuangYuYun\Model\LargeFileUploadResponse;

/**
 * 大文件上传使用示例
 */
class LargeFileUploadExample
{
    /**
     * 基本大文件上传示例（根据文件路径）
     */
    public static function basicLargeFileUpload()
    {
        echo "=== 基本大文件上传示例（根据文件路径）===\n";

        $client = new GuangYuYunClient();

        try {
            // 指定要上传的文件路径
            $filePath = "test_large_file.zip"; // 请修改为实际的文件路径

            // 检查文件是否存在
            if (!file_exists($filePath)) {
                echo "文件不存在: {$filePath}\n";
                echo "请修改filePath变量为实际存在的文件路径\n";
                return;
            }

            echo "准备上传文件: {$filePath}\n";
            $fileSize = filesize($filePath);
            echo "文件大小: {$fileSize} bytes\n";

            $authToken = "your_auth_token"; // 请修改为实际的token

            // 基本上传（默认分片大小）
            $response = $client->uploadLargeFile($filePath, $authToken);
            echo "返回值: " . $response . "\n";

            if ($response->isSuccess()) {
                echo "文件上传成功!\n";
                echo "文件ID: " . $response->getId() . "\n";
                echo "当前索引: " . $response->getFileIndex() . "\n";
                echo "是否完成: " . ($response->isUploadComplete() ? 'true' : 'false') . "\n";
            } else {
                echo "文件上传失败: " . $response->getMessage() . "\n";
                echo "错误码: " . $response->getCode() . "\n";
            }

            // 自定义分片大小上传（2MB）
            // $response2 = $client->uploadLargeFile($filePath, $authToken, 2 * 1024 * 1024, null);

            // 带异步通知链接上传
            // $notificationUrl = "https://your-server.com/upload-notification";
            // $response3 = $client->uploadLargeFile($filePath, $authToken, null, $notificationUrl);

        } catch (GuangYuYunException $e) {
            echo "上传错误: " . $e->getMessage() . "\n";
        }

        echo "\n";
    }
}

// 运行示例
if (php_sapi_name() === 'cli') {
    LargeFileUploadExample::basicLargeFileUpload();
}

