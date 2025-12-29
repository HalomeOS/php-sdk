# GuangYuYun PHP SDK

这是一个用于调用 GuangYuYun API 的 PHP SDK，提供了简单易用的接口来获取访问令牌、上传文件（小文件和大文件）和下载文件。

## 功能特性

- 简单易用的 API 接口
- 完整的参数验证
- 详细的异常处理
- 支持 JSON 序列化/反序列化
- **小文件上传（单文件最大 100MB）**
- **大文件上传支持断点续传**
- **自动文件分片处理**
- **MD5 文件校验**
- **异步通知支持**
- **文件下载支持断点续传**
- **Range 协议支持**
- **详细的下载进度监控和日志**
- **文件索引错误自动处理**
- **10 位时间戳支持**
- **根据文件路径上传**

## 安装

### Composer

在你的项目根目录下创建或编辑 `composer.json` 文件：

```json
{
    "require": {
        "guangyuyun/php-sdk": "dev-master"
    },
    "repositories": [
        {
            "type": "path",
            "url": "./php-sdk"
        }
    ]
}
```

然后运行：

```bash
composer install
```

### 手动安装

1. 下载 SDK 源码
2. 将 `src` 目录添加到你的项目 autoload 中
3. 确保 PHP 版本 >= 7.2，并安装了必要的扩展（curl, json, mbstring, openssl）

## 快速开始

### 基本用法

```php
<?php
require_once 'vendor/autoload.php';

use GuangYuYun\GuangYuYunClient;
use GuangYuYun\Exception\GuangYuYunException;

$client = new GuangYuYunClient();

try {
    $account = "your_account";
    $apiKey = "your_api_key";
    $expireTime = time() + 3600; // 10位时间戳，1小时后过期

    $response = $client->createToken($account, $apiKey, $expireTime);

    if ($response->isSuccess()) {
        echo "Token: " . $response->getToken() . "\n";
        echo "Expire Time: " . $response->getExpireTime() . "\n";
    } else {
        echo "Error: " . $response->getMessage() . "\n";
    }
} catch (GuangYuYunException $e) {
    echo "SDK Error: " . $e->getMessage() . "\n";
}
```

### 自定义服务器地址

```php
$client = new GuangYuYunClient("https://your-custom-server.com");
```

## API 文档

### GuangYuYunClient

主要的客户端类，提供所有 API 功能。

#### Token 相关方法

##### createToken()

创建访问令牌。

**方法签名：**
```php
public function createToken($account, $apiKey, $expireTime): TokenResponse
```

**参数：**
- `$account` (string) - 账号，必填
- `$apiKey` (string) - API密钥，必填
- `$expireTime` (int) - 到期时间戳（10位），必填

**返回值：**
- `TokenResponse` - Token响应结果对象

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**示例：**
```php
$client = new GuangYuYunClient();
$response = $client->createToken("your_account", "your_api_key", time() + 3600);

if ($response->isSuccess()) {
    echo "Token: " . $response->getToken() . "\n";
}
```

##### createTokenWithRequest()

使用请求对象创建访问令牌。

**方法签名：**
```php
public function createTokenWithRequest(TokenRequest $request): TokenResponse
```

**参数：**
- `$request` (TokenRequest) - Token请求参数对象

**返回值：**
- `TokenResponse` - Token响应结果对象

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**示例：**
```php
use GuangYuYun\Model\TokenRequest;

$request = new TokenRequest();
$request->setAccount("your_account");
$request->setApiKey("your_api_key");
$request->setExpireTime(time() + 3600);

$response = $client->createTokenWithRequest($request);
```

##### setAuthToken()

设置统一的认证Token。

**方法签名：**
```php
public function setAuthToken($authToken): void
```

**参数：**
- `$authToken` (string) - 认证token

**示例：**
```php
$client->setAuthToken("your_auth_token");
```

##### getAuthToken()

获取当前认证Token。

**方法签名：**
```php
public function getAuthToken(): ?string
```

**返回值：**
- `?string` - 当前认证token，如果未设置则返回null

**示例：**
```php
$token = $client->getAuthToken();
```

##### hasAuthToken()

检查是否已设置认证Token。

**方法签名：**
```php
public function hasAuthToken(): bool
```

**返回值：**
- `bool` - 是否已设置token

**示例：**
```php
if ($client->hasAuthToken()) {
    echo "Token已设置\n";
}
```

##### clearAuthToken()

清除认证Token。

**方法签名：**
```php
public function clearAuthToken(): void
```

**示例：**
```php
$client->clearAuthToken();
```

#### 小文件上传相关方法

##### uploadSmallFile()

上传小文件（单文件最大 100MB）。

**方法签名：**
```php
public function uploadSmallFile($filePath, $authToken = null): SmallFileUploadResponse
```

**参数：**
- `$filePath` (string) - 要上传的文件路径，必填
- `$authToken` (string|null) - 认证令牌，可选。如果为null，将使用通过`setAuthToken()`设置的统一token

**返回值：**
- `SmallFileUploadResponse` - 上传结果对象

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**注意事项：**
- 单文件大小不能超过 100MB，超过请使用大文件上传接口
- 不支持多文件上传
- 文件大小会在上传前自动验证

**示例：**
```php
// 方式1：直接传入token
$response = $client->uploadSmallFile("path/to/file.txt", "your_auth_token");

// 方式2：使用统一token（先设置token）
$client->setAuthToken("your_auth_token");
$response = $client->uploadSmallFile("path/to/file.txt");

if ($response->isSuccess()) {
    echo "文件ID: " . $response->getFileId() . "\n";
}
```

##### uploadSmallFileWithRequest()

使用请求对象上传小文件。

**方法签名：**
```php
public function uploadSmallFileWithRequest(SmallFileUploadRequest $request): SmallFileUploadResponse
```

**参数：**
- `$request` (SmallFileUploadRequest) - 小文件上传请求参数对象

**返回值：**
- `SmallFileUploadResponse` - 上传结果对象

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**示例：**
```php
use GuangYuYun\Model\SmallFileUploadRequest;

$request = new SmallFileUploadRequest();
$request->setFile("path/to/file.txt");
$request->setAuthToken("your_auth_token");

$response = $client->uploadSmallFileWithRequest($request);
```

#### 大文件上传相关方法

##### uploadLargeFile()

上传大文件（支持断点续传）。

**方法签名：**
```php
public function uploadLargeFile($filePath, $authToken = null, $chunkSize = null, $notificationLink = null): LargeFileUploadResponse
```

**参数：**
- `$filePath` (string) - 要上传的文件路径，必填
- `$authToken` (string|null) - 认证令牌，可选。如果为null，将使用通过`setAuthToken()`设置的统一token
- `$chunkSize` (int|null) - 分片大小（字节），可选范围1MB-10MB。如果为null，使用默认分片大小（1MB）
- `$notificationLink` (string|null) - 异步通知链接，可选

**返回值：**
- `LargeFileUploadResponse` - 上传结果对象

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**特性：**
- 支持文件索引错误自动处理 - 当服务器返回错误码 7 时，SDK 会自动从服务器指定的位置继续上传
- 自动调整分片大小，避免最后一片小于1MB
- 详细的进度日志输出

**示例：**
```php
// 基本上传（默认分片大小）
$response = $client->uploadLargeFile("path/to/large_file.zip", "your_auth_token");

// 自定义分片大小上传（2MB）
$response = $client->uploadLargeFile("path/to/large_file.zip", "your_auth_token", 2 * 1024 * 1024);

// 带异步通知链接上传
$notificationUrl = "https://your-server.com/upload-notification";
$response = $client->uploadLargeFile("path/to/large_file.zip", "your_auth_token", null, $notificationUrl);

// 使用统一token
$client->setAuthToken("your_auth_token");
$response = $client->uploadLargeFile("path/to/large_file.zip");

if ($response->isSuccess() && $response->isUploadComplete()) {
    echo "文件ID: " . $response->getId() . "\n";
}
```

##### uploadLargeFileChunk()

上传单个文件分片。

**方法签名：**
```php
public function uploadLargeFileChunk(LargeFileUploadRequest $request): LargeFileUploadResponse
```

**参数：**
- `$request` (LargeFileUploadRequest) - 大文件上传请求参数对象

**返回值：**
- `LargeFileUploadResponse` - 大文件上传响应结果对象

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常（错误码7除外，会直接返回响应对象）

**说明：**
- 此方法用于上传单个分片，通常由`uploadLargeFile()`内部调用
- 对于错误码7（文件索引错误），不抛出异常，直接返回响应对象，让调用方处理

**示例：**
```php
use GuangYuYun\Model\LargeFileUploadRequest;

$request = new LargeFileUploadRequest();
$request->setFileName("large_file.zip");
$request->setFileMd5("file_md5_hash");
$request->setFileSize(1024 * 1024 * 100); // 100MB
$request->setFileStartIndex(0);
$request->setAuthToken("your_auth_token");
$request->setFileData($chunkData); // 分片数据

$response = $client->uploadLargeFileChunk($request);
```

#### 文件下载相关方法

##### downloadFile()

下载文件（支持断点续传）。

**方法签名：**
```php
public function downloadFile($fileId, $authToken = null, $outputPath = null): FileDownloadResponse
```

**参数：**
- `$fileId` (string) - 文件ID，必填
- `$authToken` (string|null) - 认证令牌，可选。如果为null，将使用通过`setAuthToken()`设置的统一token
- `$outputPath` (string|null) - 输出文件路径，必填。如果只传了两个参数，第二个参数会被识别为outputPath

**返回值：**
- `FileDownloadResponse` - 下载结果对象

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**特性：**
- 支持断点续传
- 详细的下载进度监控 - 每片下载都会输出详细的日志信息，包括分片范围、下载速度、进度等
- 自动分片下载

**示例：**
```php
// 方式1：传入所有参数
$response = $client->downloadFile("file_id", "your_auth_token", "downloaded_file.zip");

// 方式2：使用统一token（先设置token）
$client->setAuthToken("your_auth_token");
$response = $client->downloadFile("file_id", "downloaded_file.zip");

if ($response->isSuccess()) {
    echo "文件路径: " . $response->getFilePath() . "\n";
    echo "文件大小: " . DownloadUtils::formatFileSize($response->getTotalSize()) . "\n";
    echo "下载进度: " . sprintf("%.2f", $response->getProgressPercentage()) . "%\n";
}
```

##### downloadFileWithRequest()

使用请求对象下载文件。

**方法签名：**
```php
public function downloadFileWithRequest(FileDownloadRequest $request): FileDownloadResponse
```

**参数：**
- `$request` (FileDownloadRequest) - 文件下载请求参数对象

**返回值：**
- `FileDownloadResponse` - 下载结果对象

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**示例：**
```php
use GuangYuYun\Model\FileDownloadRequest;
use GuangYuYun\Util\DownloadUtils;

$request = new FileDownloadRequest();
$request->setFileId("file_id");
$request->setAuthToken("your_auth_token");
$request->setOutputPath("downloaded_file.zip");
$request->setChunkSize(1 * 1024 * 1024); // 1MB
$request->setResumeEnabled(true);

$response = $client->downloadFileWithRequest($request);
```

##### downloadFileChunk()

下载文件分片。

**方法签名：**
```php
public function downloadFileChunk($fileId, $authToken, $startByte, $endByte): string
```

**参数：**
- `$fileId` (string) - 文件ID，必填
- `$authToken` (string) - 认证令牌，必填
- `$startByte` (int) - 起始字节，必填
- `$endByte` (int) - 结束字节，必填

**返回值：**
- `string` - 分片数据（二进制字符串）

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**说明：**
- 此方法用于下载文件的分片，通常由`downloadFile()`内部调用
- 使用HTTP Range协议实现分片下载

**示例：**
```php
$chunkData = $client->downloadFileChunk("file_id", "your_auth_token", 0, 1023); // 下载前1KB
```

##### getFileSize()

获取文件大小。

**方法签名：**
```php
public function getFileSize($fileId, $authToken = null): int
```

**参数：**
- `$fileId` (string) - 文件ID，必填
- `$authToken` (string|null) - 认证令牌，可选。如果为null，将使用通过`setAuthToken()`设置的统一token

**返回值：**
- `int` - 文件大小（字节）。如果无法确定大小，返回-1

**异常：**
- `GuangYuYunException` - 当请求失败时抛出异常

**说明：**
- 使用HTTP HEAD请求和Range协议获取文件大小
- 优先从Content-Range头获取，如果没有则从Content-Length获取

**示例：**
```php
// 方式1：传入token
$fileSize = $client->getFileSize("file_id", "your_auth_token");

// 方式2：使用统一token
$client->setAuthToken("your_auth_token");
$fileSize = $client->getFileSize("file_id");

if ($fileSize > 0) {
    echo "文件大小: " . DownloadUtils::formatFileSize($fileSize) . "\n";
}
```

## 数据模型

### TokenRequest

令牌请求参数类。

**字段：**
- `account` (string) - 账号，必填
- `apiKey` (string) - API 密钥，必填
- `expireTime` (int) - 到期时间戳（10 位），必填

**方法：**
- `getAccount()` - 获取账号
- `setAccount($account)` - 设置账号
- `getApiKey()` - 获取API密钥
- `setApiKey($apiKey)` - 设置API密钥
- `getExpireTime()` - 获取过期时间
- `setExpireTime($expireTime)` - 设置过期时间
- `toArray()` - 转换为数组

### TokenResponse

令牌响应结果类。

**字段：**
- `code` (int) - 响应状态码
- `message` (string) - 响应消息
- `data` (mixed) - 响应数据（支持字符串和对象两种格式）

**方法：**
- `isSuccess()` - 判断请求是否成功（code == 200）
- `getToken()` - 获取 Token 字符串（自动处理字符串和对象格式）
- `getExpireTime()` - 获取过期时间（兼容 TokenData 格式）

### SmallFileUploadRequest

小文件上传请求参数类。

**字段：**
- `file` (string) - 要上传的文件路径，必填
- `authToken` (string) - 认证令牌，必填

### SmallFileUploadResponse

小文件上传响应结果类。

**字段：**
- `code` (int) - 响应状态码（200 表示成功）
- `message` (string) - 响应消息
- `data` (string) - 文件 ID

**方法：**
- `isSuccess()` - 判断请求是否成功（code == 200）
- `getFileId()` - 获取文件 ID（data 字段的别名）

### LargeFileUploadRequest

大文件上传请求参数类。

**字段：**
- `fileName` (string) - 文件名，必填
- `fileMd5` (string) - 文件 MD5 值，必填
- `fileSize` (int) - 文件大小，必填
- `fileStartIndex` (int) - 文件起始索引，必填
- `authToken` (string) - 认证令牌，必填
- `fileData` (string) - 文件数据（二进制字符串），必填
- `notificationLink` (string|null) - 异步通知链接，可选

### LargeFileUploadResponse

大文件上传响应结果类。

**字段：**
- `code` (int) - 响应状态码
- `message` (string) - 响应消息
- `id` (string) - 文件 ID
- `fileIndex` (string) - 当前文件索引

**方法：**
- `isSuccess()` - 判断请求是否成功
- `isUploadComplete()` - 判断是否上传完成
- `getFileIndexAsLong()` - 获取文件索引（int 类型）

### FileDownloadRequest

文件下载请求参数类。

**字段：**
- `fileId` (string) - 文件 ID，必填
- `authToken` (string) - 认证令牌，必填
- `outputPath` (string) - 输出文件路径，必填
- `chunkSize` (int|null) - 分片大小，可选
- `resumeEnabled` (bool) - 是否启用断点续传，可选（默认true）

### FileDownloadResponse

文件下载响应结果类。

**字段：**
- `success` (bool) - 是否成功
- `message` (string) - 响应消息
- `filePath` (string) - 文件路径
- `totalSize` (int) - 文件总大小
- `downloadedSize` (int) - 已下载大小
- `fileId` (string) - 文件 ID
- `completed` (bool) - 是否完成

**方法：**
- `isSuccess()` - 判断请求是否成功
- `isCompleted()` - 判断是否下载完成
- `getProgressPercentage()` - 获取下载进度百分比
- `getRemainingBytes()` - 获取剩余字节数

## 错误处理

SDK 会抛出`GuangYuYunException`异常来处理各种错误情况：

- 参数验证失败
- 网络连接错误
- API 调用失败
- JSON 解析错误
- 文件不存在或无法读取
- 分片大小超出范围（1MB-10MB）
- MD5 计算失败
- 下载分片大小超出范围（64KB-10MB）
- Range 请求失败
- 文件大小获取失败
- **文件索引错误（错误码 7）** - SDK 会自动处理，从服务器指定的位置继续上传

**小文件上传错误码：**

- `200` - 成功
- `4` - 不支持多文件上传
- `5` - 单文件大小不能超过 100M，大文件上传请调用大文件上传接口
- `6` - 文件错误
- `7` - 添加到分布式存储系统错误
- `8` - 写入数据库错误

**示例：**

```php
try {
    // Token 相关错误处理
    $response = $client->createToken($account, $apiKey, $expireTime);
    // 处理成功响应
} catch (GuangYuYunException $e) {
    // 处理SDK异常
    echo "Error: " . $e->getMessage() . "\n";
    if ($e->getErrorCode() !== null) {
        echo "Error Code: " . $e->getErrorCode() . "\n";
    }
}

try {
    // 小文件上传错误处理
    $response = $client->uploadSmallFile($filePath, $authToken);
    if ($response->isSuccess()) {
        echo "小文件上传成功! 文件ID: " . $response->getFileId() . "\n";
    } else {
        echo "小文件上传失败: " . $response->getMessage() . "\n";
        echo "错误码: " . $response->getCode() . "\n";
    }
} catch (GuangYuYunException $e) {
    echo "小文件上传失败: " . $e->getMessage() . "\n";
}

try {
    // 大文件上传错误处理
    $response = $client->uploadLargeFile($filePath, $authToken);
    if ($response->isSuccess() && $response->isUploadComplete()) {
        echo "大文件上传成功! 文件ID: " . $response->getId() . "\n";
    } else {
        echo "大文件上传失败: " . $response->getMessage() . "\n";
        if ($response->getCode() == 7) {
            echo "检测到文件索引错误，SDK会自动处理\n";
        }
    }
} catch (GuangYuYunException $e) {
    echo "大文件上传失败: " . $e->getMessage() . "\n";
}

try {
    // 文件下载错误处理
    $response = $client->downloadFile($fileId, $authToken, $outputPath);
    if ($response->isSuccess()) {
        echo "文件下载成功! 路径: " . $response->getFilePath() . "\n";
    }
} catch (GuangYuYunException $e) {
    echo "文件下载失败: " . $e->getMessage() . "\n";
}
```

## 工具类

### FileUtils

文件工具类，提供文件操作相关方法。

**方法：**
- `calculateMD5($filePath)` - 计算文件的MD5值
- `getMinChunkSize()` - 获取最小分片大小（1MB）
- `isValidChunkSize($chunkSize)` - 验证分片大小是否在有效范围内（1MB-10MB）
- `readFileChunk($filePath, $startIndex, $chunkSize)` - 读取文件分片

### DownloadUtils

下载工具类，提供下载相关方法。

**方法：**
- `getDefaultChunkSize()` - 获取默认分片大小（1MB）
- `isValidChunkSize($chunkSize)` - 验证分片大小是否在有效范围内（64KB-10MB）
- `fileExists($filePath)` - 检查文件是否存在
- `getFileSize($filePath)` - 获取文件大小
- `createDirectories($filePath)` - 创建目录（如果不存在）
- `appendToFile($filePath, $data)` - 将数据追加到文件
- `writeToFile($filePath, $data)` - 将数据写入文件（覆盖模式）
- `formatFileSize($bytes)` - 格式化文件大小
- `formatSpeed($bytesPerSecond)` - 格式化下载速度

## 版本历史

### v1.0.0 (最新)

- ✅ 基本 Token 创建功能（10 位时间戳）
- ✅ **小文件上传（单文件最大 100MB，multipart/form-data）**
- ✅ 大文件上传（分片、断点续传、错误码 7 续传指引）
- ✅ 文件下载（断点续传、详细分片日志、进度统计）
- ✅ 获取文件大小（支持 Range/Content-Length 兼容）
- ✅ MD5 校验、分片大小校验
- ✅ 统一 Token 管理（setAuthToken/getAuthToken/hasAuthToken/clearAuthToken）

## 许可证

MIT License

## 支持

如有问题或建议，请联系开发团队。

