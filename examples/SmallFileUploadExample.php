<?php

require_once __DIR__ . '/../vendor/autoload.php';

use GuangYuYun\GuangYuYunClient;
use GuangYuYun\Exception\GuangYuYunException;
use GuangYuYun\Model\SmallFileUploadResponse;

/**
 * 小文件上传使用示例
 */
class SmallFileUploadExample
{
    /**
     * 基本小文件上传示例（根据文件路径）
     */
    public static function basicSmallFileUpload()
    {
        echo "=== 基本小文件上传示例（根据文件路径）===\n";

        $client = new GuangYuYunClient();

        try {
            // 指定要上传的文件路径
            $filePath = "test_small_file.txt"; // 请修改为实际的文件路径

            // 如果文件不存在，创建一个测试文件
            if (!file_exists($filePath)) {
                echo "文件不存在，创建测试文件: {$filePath}\n";
                self::createTestFile($filePath, 1024); // 创建1KB的测试文件
            }

            // 检查文件是否存在
            if (!file_exists($filePath)) {
                echo "文件不存在: {$filePath}\n";
                echo "请修改filePath变量为实际存在的文件路径\n";
                return;
            }

            echo "准备上传文件: " . realpath($filePath) . "\n";
            $fileSize = filesize($filePath);
            echo "文件大小: {$fileSize} bytes (" . self::formatFileSize($fileSize) . ")\n";

            $authToken = "your_auth_token"; // 请修改为实际的token

            $response = $client->uploadSmallFile($filePath, $authToken);
            echo "返回值: " . $response . "\n";

            if ($response->isSuccess()) {
                echo "✓ 文件上传成功!\n";
                echo "文件ID: " . $response->getFileId() . "\n";
                echo "返回消息: " . $response->getMessage() . "\n";
            } else {
                echo "✗ 文件上传失败: " . $response->getMessage() . "\n";
                echo "错误码: " . $response->getCode() . "\n";
            }

        } catch (GuangYuYunException $e) {
            echo "✗ 上传错误: " . $e->getMessage() . "\n";
            if ($e->getErrorCode() !== null) {
                echo "错误码: " . $e->getErrorCode() . "\n";
            }
        } catch (\Exception $e) {
            echo "✗ 文件操作错误: " . $e->getMessage() . "\n";
        }

        echo "\n";
    }

    /**
     * 创建测试文件
     */
    private static function createTestFile($fileName, $size)
    {
        $testData = "This is test data for small file upload. ";
        $repeatCount = (int)($size / strlen($testData)) + 1;
        $content = str_repeat($testData, $repeatCount);
        $content = substr($content, 0, $size);
        file_put_contents($fileName, $content);
    }

    /**
     * 格式化文件大小
     */
    private static function formatFileSize($size)
    {
        if ($size < 1024) {
            return $size . " B";
        } elseif ($size < 1024 * 1024) {
            return sprintf("%.2f KB", $size / 1024.0);
        } else {
            return sprintf("%.2f MB", $size / (1024.0 * 1024.0));
        }
    }
}

// 运行示例
if (php_sapi_name() === 'cli') {
    SmallFileUploadExample::basicSmallFileUpload();
}

