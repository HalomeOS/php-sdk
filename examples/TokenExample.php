<?php

require_once __DIR__ . '/../vendor/autoload.php';

use GuangYuYun\GuangYuYunClient;
use GuangYuYun\Exception\GuangYuYunException;
use GuangYuYun\Model\TokenResponse;

/**
 * GuangYuYun SDK使用示例
 */
class TokenExample
{
    /**
     * 基本用法示例
     */
    public static function tokenExample()
    {
        echo "=== 基本用法示例 ===\n";

        $client = new GuangYuYunClient();

        try {
            $account = "your_account";
            $apiKey = "your_api_key";
            $expireTime = time() + 7200; // 10位时间戳，2小时后过期

            $response = $client->createToken($account, $apiKey, $expireTime);

            if ($response->isSuccess()) {
                echo "✓ Token创建成功!\n";
                echo "Token: " . $response->getToken() . "\n";
                echo "过期时间: " . $expireTime . "\n";
            } else {
                echo "✗ Token创建失败: " . $response->getMessage() . "\n";
            }

        } catch (GuangYuYunException $e) {
            echo "✗ SDK错误: " . $e->getMessage() . "\n";
        }

        echo "\n";
    }
}

// 运行示例
if (php_sapi_name() === 'cli') {
    TokenExample::tokenExample();
}

