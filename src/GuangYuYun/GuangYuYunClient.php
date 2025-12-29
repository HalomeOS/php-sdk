<?php

namespace GuangYuYun;

use GuangYuYun\Exception\GuangYuYunException;
use GuangYuYun\Model\FileDownloadRequest;
use GuangYuYun\Model\FileDownloadResponse;
use GuangYuYun\Model\LargeFileUploadRequest;
use GuangYuYun\Model\LargeFileUploadResponse;
use GuangYuYun\Model\SmallFileUploadRequest;
use GuangYuYun\Model\SmallFileUploadResponse;
use GuangYuYun\Model\TokenRequest;
use GuangYuYun\Model\TokenResponse;
use GuangYuYun\Util\DownloadUtils;
use GuangYuYun\Util\FileUtils;

/**
 * GuangYuYun API客户端
 */
class GuangYuYunClient
{
    private const DEFAULT_BASE_URL = "https://gw.halome.cc";
    private const CREATE_TOKEN_ENDPOINT = "/u/createToken"; // 创建Token
    private const LARGE_FILE_UPLOAD_ENDPOINT = "/v1/addLargeFile"; // 大文件上传
    private const SMALL_FILE_UPLOAD_ENDPOINT = "/v1/add"; // 小文件上传
    private const FILE_DOWNLOAD_ENDPOINT = "/v1/cat"; // 下载

    private $baseUrl;
    private $authToken; // 统一的认证token

    /**
     * 使用默认配置创建客户端
     */
    public function __construct($baseUrl = null)
    {
        $this->baseUrl = $baseUrl ?: self::DEFAULT_BASE_URL;
    }

    /**
     * 设置认证Token
     * 
     * @param string $authToken 认证token
     */
    public function setAuthToken($authToken)
    {
        $this->authToken = $authToken;
    }

    /**
     * 获取当前认证Token
     * 
     * @return string 当前认证token
     */
    public function getAuthToken()
    {
        return $this->authToken;
    }

    /**
     * 检查是否已设置认证Token
     * 
     * @return bool 是否已设置token
     */
    public function hasAuthToken()
    {
        return $this->authToken !== null && !empty(trim($this->authToken));
    }

    /**
     * 清除认证Token
     */
    public function clearAuthToken()
    {
        $this->authToken = null;
    }

    /**
     * 创建Token
     * 
     * @param string $account 账号
     * @param string $apiKey API密钥
     * @param int $expireTime 到期时间戳
     * @return TokenResponse Token响应结果
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function createToken($account, $apiKey, $expireTime)
    {
        $request = new TokenRequest($account, $apiKey, $expireTime);
        return $this->createTokenWithRequest($request);
    }

    /**
     * 创建Token
     * 
     * @param TokenRequest $request Token请求参数
     * @return TokenResponse Token响应结果
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function createTokenWithRequest(TokenRequest $request)
    {
        $this->validateTokenRequest($request);

        $url = $this->baseUrl . self::CREATE_TOKEN_ENDPOINT;
        $jsonRequest = json_encode($request->toArray());

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json; charset=UTF-8'
            ],
            CURLOPT_POSTFIELDS => $jsonRequest,
            CURLOPT_TIMEOUT => 30
        ]);

        $responseBody = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($responseBody === false || !empty($error)) {
            throw new GuangYuYunException("Network error: " . $error);
        }

        $responseData = json_decode($responseBody, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new GuangYuYunException("Failed to parse response: " . json_last_error_msg());
        }

        $tokenResponse = new TokenResponse();
        $tokenResponse->setCode($responseData['code'] ?? null);
        $tokenResponse->setMessage($responseData['message'] ?? null);
        $tokenResponse->setData($responseData['data'] ?? null);

        if (!$tokenResponse->isSuccess()) {
            throw new GuangYuYunException(
                "Failed to create token: " . $tokenResponse->getMessage(),
                $tokenResponse->getCode()
            );
        }

        return $tokenResponse;
    }

    /**
     * 上传小文件
     * 
     * @param string $filePath 要上传的文件路径
     * @param string $authToken 认证令牌
     * @return SmallFileUploadResponse 上传结果
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function uploadSmallFile($filePath, $authToken = null)
    {
        if ($authToken === null) {
            if (!$this->hasAuthToken()) {
                throw new GuangYuYunException("AuthToken not set. Please call setAuthToken() first or use uploadSmallFile(filePath, authToken)");
            }
            $authToken = $this->authToken;
        }

        $request = new SmallFileUploadRequest($filePath, $authToken);
        return $this->uploadSmallFileWithRequest($request);
    }

    /**
     * 上传小文件
     * 
     * @param SmallFileUploadRequest $request 小文件上传请求参数
     * @return SmallFileUploadResponse 上传结果
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function uploadSmallFileWithRequest(SmallFileUploadRequest $request)
    {
        $this->validateSmallFileUploadRequest($request);

        $filePath = $request->getFile();
        if (!file_exists($filePath)) {
            throw new GuangYuYunException("File does not exist: {$filePath}");
        }

        // 检查文件大小（不能超过100MB）
        $fileSize = filesize($filePath);
        $maxSize = 100 * 1024 * 1024; // 100MB
        if ($fileSize > $maxSize) {
            throw new GuangYuYunException("File size exceeds 100MB. Please use large file upload interface for files larger than 100MB");
        }

        $url = $this->baseUrl . self::SMALL_FILE_UPLOAD_ENDPOINT;

        // 使用CURLFile上传文件
        $cfile = new \CURLFile($filePath, mime_content_type($filePath) ?: 'application/octet-stream', basename($filePath));

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'AuthToken: ' . $request->getAuthToken()
            ],
            CURLOPT_POSTFIELDS => [
                'file' => $cfile
            ],
            CURLOPT_TIMEOUT => 300 // 5分钟超时
        ]);

        $responseBody = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($responseBody === false || !empty($error)) {
            throw new GuangYuYunException("Network error: " . $error);
        }

        $responseData = json_decode($responseBody, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new GuangYuYunException("Failed to parse response: " . json_last_error_msg());
        }

        $uploadResponse = new SmallFileUploadResponse();
        $uploadResponse->setCode($responseData['code'] ?? null);
        $uploadResponse->setMessage($responseData['message'] ?? null);
        $uploadResponse->setData($responseData['data'] ?? null);

        if (!$uploadResponse->isSuccess()) {
            $errorMessage = $this->getErrorMessage($uploadResponse->getCode(), $uploadResponse->getMessage());
            throw new GuangYuYunException(
                "Failed to upload file: " . $errorMessage,
                $uploadResponse->getCode()
            );
        }

        return $uploadResponse;
    }

    /**
     * 根据错误码获取错误消息
     */
    private function getErrorMessage($code, $defaultMessage)
    {
        if ($code === null) {
            return $defaultMessage ?: "Unknown error";
        }

        switch ($code) {
            case 4:
                return "不支持多文件上传";
            case 5:
                return "单文件大小不能超过100M,大文件上传请调用大文件上传接口";
            case 6:
                return "文件错误";
            case 7:
                return "添加到分布式存储系统错误";
            case 8:
                return "写入数据库错误";
            default:
                return $defaultMessage ?: "Unknown error code: " . $code;
        }
    }

    /**
     * 验证Token请求参数
     */
    private function validateTokenRequest(TokenRequest $request)
    {
        if ($request === null) {
            throw new GuangYuYunException("Request cannot be null");
        }

        if (empty($request->getAccount())) {
            throw new GuangYuYunException("Account cannot be null or empty");
        }

        if (empty($request->getApiKey())) {
            throw new GuangYuYunException("ApiKey cannot be null or empty");
        }

        if ($request->getExpireTime() === null || $request->getExpireTime() <= 0) {
            throw new GuangYuYunException("ExpireTime must be a positive number");
        }
    }

    /**
     * 上传大文件分片
     * 
     * @param LargeFileUploadRequest $request 大文件上传请求参数
     * @return LargeFileUploadResponse 大文件上传响应结果
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function uploadLargeFileChunk(LargeFileUploadRequest $request)
    {
        $this->validateLargeFileUploadRequest($request);

        $url = $this->baseUrl . self::LARGE_FILE_UPLOAD_ENDPOINT;

        $headers = [
            'FileStartIndex: ' . $request->getFileStartIndex(),
            'FileSize: ' . $request->getFileSize(),
            'FileName: ' . $request->getFileName(),
            'FileMd5: ' . $request->getFileMd5(),
            'AuthToken: ' . $request->getAuthToken()
        ];

        if ($request->getNotificationLink() !== null && !empty(trim($request->getNotificationLink()))) {
            $headers[] = 'NotificationLink: ' . $request->getNotificationLink();
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => $request->getFileData(),
            CURLOPT_TIMEOUT => 300 // 5分钟超时
        ]);

        $responseBody = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($responseBody === false || !empty($error)) {
            throw new GuangYuYunException("Network error: " . $error);
        }

        $responseData = json_decode($responseBody, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new GuangYuYunException("Failed to parse response: " . json_last_error_msg());
        }

        $uploadResponse = new LargeFileUploadResponse();
        $uploadResponse->setCode($responseData['code'] ?? null);
        $uploadResponse->setMessage($responseData['message'] ?? null);
        $uploadResponse->setFileIndex($responseData['fileIndex'] ?? null);
        $uploadResponse->setId($responseData['id'] ?? null);

        // 对于错误码7（文件索引错误），不抛出异常，直接返回响应对象
        // 让调用方处理这种情况
        if (!$uploadResponse->isSuccess() && $uploadResponse->getCode() != 7) {
            throw new GuangYuYunException(
                "Failed to upload file chunk: " . $uploadResponse->getMessage(),
                $uploadResponse->getCode()
            );
        }

        return $uploadResponse;
    }

    /**
     * 上传大文件（支持断点续传）
     * 
     * @param string $filePath 要上传的文件路径
     * @param string $authToken 认证令牌
     * @param int $chunkSize 分片大小（字节），可选范围1MB-10MB
     * @param string $notificationLink 异步通知链接（可选）
     * @return LargeFileUploadResponse 上传结果
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function uploadLargeFile($filePath, $authToken = null, $chunkSize = null, $notificationLink = null)
    {
        if (!file_exists($filePath)) {
            throw new GuangYuYunException("File does not exist");
        }

        if ($authToken === null) {
            if (!$this->hasAuthToken()) {
                throw new GuangYuYunException("AuthToken not set. Please call setAuthToken() first or use uploadLargeFile(filePath, authToken)");
            }
            $authToken = $this->authToken;
        }

        // 使用默认分片大小
        if ($chunkSize === null) {
            $chunkSize = FileUtils::getMinChunkSize();
        }

        // 验证分片大小
        if (!FileUtils::isValidChunkSize($chunkSize)) {
            throw new GuangYuYunException("Chunk size must be between 1MB and 10MB");
        }

        // 在上传前尽量调整分片大小，避免最后一片小于1MB而被服务端拒绝
        $fileSize = filesize($filePath);
        $minChunk = FileUtils::getMinChunkSize();
        if ($fileSize > 0) {
            $remainder = $fileSize % $chunkSize;
            if ($remainder > 0 && $remainder < $minChunk) {
                $step = 64 * 1024; // 64KB步进调整
                $original = $chunkSize;
                $adjusted = false;
                
                // 优先尝试减小分片大小
                for ($candidate = $chunkSize - $step; $candidate >= $minChunk; $candidate -= $step) {
                    if (!FileUtils::isValidChunkSize($candidate)) {
                        continue;
                    }
                    $r = $fileSize % $candidate;
                    if ($r == 0 || $r >= $minChunk) {
                        $chunkSize = $candidate;
                        $adjusted = true;
                        break;
                    }
                }
                
                // 再尝试增大分片大小
                if (!$adjusted) {
                    for ($candidate = $chunkSize + $step; FileUtils::isValidChunkSize($candidate); $candidate += $step) {
                        $r = $fileSize % $candidate;
                        if ($r == 0 || $r >= $minChunk) {
                            $chunkSize = $candidate;
                            $adjusted = true;
                            break;
                        }
                    }
                }
                
                if ($adjusted) {
                    echo "自动调整分片大小以保证最后一片≥1MB: {$original} -> {$chunkSize} bytes (" . 
                         sprintf("%.2f", $chunkSize / (1024.0 * 1024.0)) . " MB)\n";
                } else {
                    echo "未能在1MB-10MB范围内找到可避免最后一片<1MB的分片大小，可能导致最后一片被拒绝。建议手动调整分片大小。\n";
                }
            }
        }

        $fileName = basename($filePath);
        $fileMd5 = FileUtils::calculateMD5($filePath);
        
        echo "上传参数 -> 文件名: {$fileName}, 文件MD5: {$fileMd5}, 文件大小: {$fileSize} bytes (" . 
             DownloadUtils::formatFileSize($fileSize) . ")\n";
        echo "上传参数 -> 分片大小: {$chunkSize} bytes (" . sprintf("%.2f", $chunkSize / (1024.0 * 1024.0)) . " MB)\n";

        $currentIndex = 0;
        $chunkNumber = 1;
        $lastResponse = null;

        while ($currentIndex < $fileSize) {
            // 计算当前分片大小
            $currentChunkSize = min($chunkSize, $fileSize - $currentIndex);

            // 打印分片日志
            echo "=== 上传分片 {$chunkNumber} ===\n";
            echo "起始索引: {$currentIndex} bytes\n";
            echo "计划上传分片大小: {$currentChunkSize} bytes (" . 
                 sprintf("%.2f", $currentChunkSize / (1024.0 * 1024.0)) . " MB)\n";
            
            if ($currentChunkSize < 1024 * 1024) {
                echo "[警告] 当前分片小于1MB，可能被服务端拒绝。建议调整分片大小避免最后一片 < 1MB。\n";
            } elseif ($currentChunkSize > 50 * 1024 * 1024) {
                echo "[警告] 当前分片大于50MB，服务端不允许。\n";
            }

            // 读取文件分片
            $chunkData = FileUtils::readFileChunk($filePath, $currentIndex, $currentChunkSize);

            // 创建上传请求
            $request = new LargeFileUploadRequest();
            $request->setFileName($fileName);
            $request->setFileMd5($fileMd5);
            $request->setFileSize($fileSize);
            $request->setFileStartIndex($currentIndex);
            $request->setAuthToken($authToken);
            $request->setNotificationLink($notificationLink);
            $request->setFileData($chunkData);

            // 上传分片
            $lastResponse = $this->uploadLargeFileChunk($request);
            echo $lastResponse . "\n";

            if ($lastResponse->isSuccess()) {
                echo "分片 {$chunkNumber} 上传成功，当前索引 {$lastResponse->getFileIndex()}\n";
                $currentIndex = $lastResponse->getFileIndexAsLong();
                $chunkNumber++;

                if ($lastResponse->isUploadComplete()) {
                    echo "所有分片上传完成 文件ID: {$lastResponse->getId()}\n";
                    break;
                }
            } else {
                // 检查返回值是否为7（文件索引错误，需要从特定位置继续上传）
                if ($lastResponse->getCode() == 7) {
                    echo "服务器返回码7（文件索引错误），需要从fileIndex位置继续上传\n";
                    $serverFileIndex = $lastResponse->getFileIndexAsLong();

                    echo "当前客户端索引: {$currentIndex}\n";
                    echo "服务器期望索引: {$serverFileIndex}\n";

                    if ($serverFileIndex > $currentIndex) {
                        echo "从服务器指定的索引 {$serverFileIndex} 继续上传（跳过 " . 
                             ($serverFileIndex - $currentIndex) . " 字节）\n";
                        $currentIndex = $serverFileIndex;
                        // 重新计算分片号
                        $chunkNumber = (int)($currentIndex / $chunkSize) + 1;
                        echo "调整后的分片号: {$chunkNumber}\n";
                        continue; // 继续下一轮循环，跳过当前分片
                    } elseif ($serverFileIndex < $currentIndex) {
                        echo "服务器期望的索引 {$serverFileIndex} 小于当前索引 {$currentIndex}，可能存在重复上传\n";
                        // 如果服务器索引小于当前索引，说明可能已经上传过了，直接使用服务器返回的索引
                        $currentIndex = $serverFileIndex;
                        $chunkNumber = (int)($currentIndex / $chunkSize) + 1;
                        echo "调整后的分片号: {$chunkNumber}\n";
                        continue;
                    } else {
                        echo "服务器索引与当前索引相同，继续正常上传\n";
                        $currentIndex = $lastResponse->getFileIndexAsLong();
                        $chunkNumber++;
                    }
                } else {
                    echo "分片 {$chunkNumber} 上传失败: {$lastResponse->getMessage()} (错误码: {$lastResponse->getCode()})\n";
                    echo "失败分片信息 -> 起始索引: {$currentIndex}, 大小: {$currentChunkSize} bytes (" . 
                         sprintf("%.2f", $currentChunkSize / (1024.0 * 1024.0)) . " MB)\n";
                    break;
                }
            }

            // 如果上传完成，退出循环
            if ($lastResponse->isUploadComplete()) {
                break;
            }
        }

        return $lastResponse;
    }

    /**
     * 验证大文件上传请求参数
     */
    private function validateLargeFileUploadRequest(LargeFileUploadRequest $request)
    {
        if ($request === null) {
            throw new GuangYuYunException("Request cannot be null");
        }

        if (empty($request->getFileName())) {
            throw new GuangYuYunException("FileName cannot be null or empty");
        }

        if (empty($request->getFileMd5())) {
            throw new GuangYuYunException("FileMd5 cannot be null or empty");
        }

        if ($request->getFileSize() === null || $request->getFileSize() <= 0) {
            throw new GuangYuYunException("FileSize must be a positive number");
        }

        if ($request->getFileStartIndex() === null || $request->getFileStartIndex() < 0) {
            throw new GuangYuYunException("FileStartIndex must be a non-negative number");
        }

        if (empty($request->getAuthToken())) {
            throw new GuangYuYunException("AuthToken cannot be null or empty");
        }

        if ($request->getFileData() === null || empty($request->getFileData())) {
            throw new GuangYuYunException("FileData cannot be null or empty");
        }
    }

    /**
     * 验证小文件上传请求参数
     */
    private function validateSmallFileUploadRequest(SmallFileUploadRequest $request)
    {
        if ($request === null) {
            throw new GuangYuYunException("Request cannot be null");
        }

        if (empty($request->getFile())) {
            throw new GuangYuYunException("File cannot be null");
        }

        if (!file_exists($request->getFile())) {
            throw new GuangYuYunException("File does not exist: " . $request->getFile());
        }

        if (is_dir($request->getFile())) {
            throw new GuangYuYunException("File cannot be a directory");
        }

        if (empty($request->getAuthToken())) {
            throw new GuangYuYunException("AuthToken cannot be null or empty");
        }
    }

    /**
     * 下载文件（支持断点续传）
     * 
     * @param string $fileId 文件ID
     * @param string $authToken 认证令牌
     * @param string $outputPath 输出文件路径
     * @return FileDownloadResponse 下载结果
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function downloadFile($fileId, $authToken = null, $outputPath = null)
    {
        // 如果只传了两个参数，第二个是outputPath
        if ($outputPath === null && $authToken !== null && !empty($authToken) && strpos($authToken, '/') !== false) {
            $outputPath = $authToken;
            $authToken = null;
        }

        if ($authToken === null) {
            if (!$this->hasAuthToken()) {
                throw new GuangYuYunException("AuthToken not set. Please call setAuthToken() first or use downloadFile(fileId, authToken, outputPath)");
            }
            $authToken = $this->authToken;
        }

        $request = new FileDownloadRequest($fileId, $authToken, $outputPath);
        return $this->downloadFileWithRequest($request);
    }

    /**
     * 下载文件（支持断点续传）
     * 
     * @param FileDownloadRequest $request 文件下载请求参数
     * @return FileDownloadResponse 下载结果
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function downloadFileWithRequest(FileDownloadRequest $request)
    {
        $this->validateDownloadRequest($request);

        $url = $this->baseUrl . self::FILE_DOWNLOAD_ENDPOINT . "?id=" . urlencode($request->getFileId());

        echo "开始下载文件: {$request->getFileId()} 到 {$request->getOutputPath()}\n";

        // 创建输出目录
        DownloadUtils::createDirectories($request->getOutputPath());

        // 检查是否需要断点续传
        $startByte = 0;
        if ($request->isResumeEnabled() && DownloadUtils::fileExists($request->getOutputPath())) {
            $startByte = DownloadUtils::getFileSize($request->getOutputPath());
            echo "断点续传，从字节位置: {$startByte}\n";
        }

        // 获取文件总大小
        $totalSize = $this->getFileSize($request->getFileId(), $request->getAuthToken());
        if ($totalSize <= 0) {
            throw new GuangYuYunException("Unable to determine file size");
        }

        // 如果已经下载完成
        if ($startByte >= $totalSize) {
            $response = new FileDownloadResponse(true, "File already downloaded");
            $response->setFilePath($request->getOutputPath());
            $response->setTotalSize($totalSize);
            $response->setDownloadedSize($totalSize);
            $response->setFileId($request->getFileId());
            $response->setCompleted(true);
            return $response;
        }

        // 设置默认分片大小
        $chunkSize = $request->getChunkSize() !== null ? $request->getChunkSize() : DownloadUtils::getDefaultChunkSize();
        if (!DownloadUtils::isValidChunkSize($chunkSize)) {
            $chunkSize = DownloadUtils::getDefaultChunkSize();
        }

        $downloadedSize = $startByte;
        $currentByte = $startByte;
        $chunkNumber = 1;

        while ($currentByte < $totalSize) {
            $endByte = min($currentByte + $chunkSize - 1, $totalSize - 1);

            echo "=== 下载分片 {$chunkNumber} ===\n";
            echo "分片范围: {$currentByte} - {$endByte} bytes\n";
            echo "分片大小: " . ($endByte - $currentByte + 1) . " bytes\n";
            echo "开始下载分片...\n";

            $startTime = microtime(true);
            $chunkData = $this->downloadFileChunk($request->getFileId(), $request->getAuthToken(), $currentByte, $endByte);
            $endTime = microtime(true);

            if (empty($chunkData)) {
                throw new GuangYuYunException("Received empty chunk data");
            }

            $chunkLength = strlen($chunkData);
            $elapsed = ($endTime - $startTime) * 1000; // 转换为毫秒
            $speed = $elapsed > 0 ? ($chunkLength * 1000 / $elapsed) : 0;

            echo "分片下载完成!\n";
            echo "实际下载大小: {$chunkLength} bytes\n";
            echo "下载耗时: " . sprintf("%.2f", $elapsed) . " ms\n";
            echo "下载速度: " . DownloadUtils::formatSpeed($speed) . "\n";

            // 追加数据到文件
            if ($currentByte == 0) {
                // 第一次下载，创建新文件
                echo "创建新文件: {$request->getOutputPath()}\n";
                DownloadUtils::writeToFile($request->getOutputPath(), $chunkData);
            } else {
                // 断点续传，追加数据
                echo "追加数据到文件...\n";
                DownloadUtils::appendToFile($request->getOutputPath(), $chunkData);
            }

            $downloadedSize += $chunkLength;
            $currentByte = $downloadedSize;

            $progress = ($downloadedSize / $totalSize) * 100;
            echo "总进度: {$downloadedSize}/{$totalSize} bytes (" . sprintf("%.2f", $progress) . "%)\n";
            echo "剩余大小: " . ($totalSize - $downloadedSize) . " bytes\n";
            echo "\n";

            $chunkNumber++;
        }

        $response = new FileDownloadResponse(true, "Download completed successfully");
        $response->setFilePath($request->getOutputPath());
        $response->setTotalSize($totalSize);
        $response->setDownloadedSize($downloadedSize);
        $response->setFileId($request->getFileId());
        $response->setCompleted(true);

        echo "文件下载完成: {$request->getOutputPath()} (" . DownloadUtils::formatFileSize($downloadedSize) . ")\n";

        return $response;
    }

    /**
     * 下载文件分片
     * 
     * @param string $fileId 文件ID
     * @param string $authToken 认证令牌
     * @param int $startByte 起始字节
     * @param int $endByte 结束字节
     * @return string 分片数据
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function downloadFileChunk($fileId, $authToken, $startByte, $endByte)
    {
        $url = $this->baseUrl . self::FILE_DOWNLOAD_ENDPOINT . "?id=" . urlencode($fileId);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'AuthToken: ' . $authToken,
                'Range: bytes=' . $startByte . '-' . $endByte
            ],
            CURLOPT_TIMEOUT => 300 // 5分钟超时
        ]);

        $data = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($data === false || !empty($error)) {
            throw new GuangYuYunException("Network error: " . $error);
        }

        if ($httpCode == 206 || $httpCode == 200) {
            return $data;
        } else {
            throw new GuangYuYunException("HTTP error: " . $httpCode);
        }
    }

    /**
     * 获取文件大小
     * 
     * @param string $fileId 文件ID
     * @param string $authToken 认证令牌
     * @return int 文件大小
     * @throws GuangYuYunException 当请求失败时抛出异常
     */
    public function getFileSize($fileId, $authToken = null)
    {
        if ($authToken === null) {
            if (!$this->hasAuthToken()) {
                throw new GuangYuYunException("AuthToken not set. Please call setAuthToken() first or use getFileSize(fileId, authToken)");
            }
            $authToken = $this->authToken;
        }

        $url = $this->baseUrl . self::FILE_DOWNLOAD_ENDPOINT . "?id=" . urlencode($fileId);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_NOBODY => true, // HEAD请求
            CURLOPT_HTTPHEADER => [
                'AuthToken: ' . $authToken,
                'Range: bytes=0-0' // 只请求第一个字节
            ],
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false || !empty($error)) {
            throw new GuangYuYunException("Network error: " . $error);
        }

        // 解析Content-Range头: Content-Range: bytes 0-0/1234567
        if (preg_match('/Content-Range:\s*bytes\s+\d+-\d+\/(\d+)/i', $response, $matches)) {
            return (int)$matches[1];
        }

        // 如果没有Content-Range头，尝试从Content-Length获取
        if (preg_match('/Content-Length:\s*(\d+)/i', $response, $matches)) {
            return (int)$matches[1];
        }

        // 如果都没有，返回-1表示无法确定大小
        return -1;
    }

    /**
     * 关闭客户端资源
     * 
     * 注意：在PHP中，curl资源会在请求完成后自动释放，此方法主要用于API一致性
     */
    public function close()
    {
        // PHP中curl资源会在请求完成后自动释放，无需手动关闭
        // 此方法保留用于API一致性，与Java SDK保持一致
    }

    /**
     * 验证下载请求参数
     */
    private function validateDownloadRequest(FileDownloadRequest $request)
    {
        if ($request === null) {
            throw new GuangYuYunException("Request cannot be null");
        }

        if (empty($request->getFileId())) {
            throw new GuangYuYunException("FileId cannot be null or empty");
        }

        if (empty($request->getAuthToken())) {
            throw new GuangYuYunException("AuthToken cannot be null or empty");
        }

        if (empty($request->getOutputPath())) {
            throw new GuangYuYunException("OutputPath cannot be null or empty");
        }

        if ($request->getChunkSize() !== null && !DownloadUtils::isValidChunkSize($request->getChunkSize())) {
            throw new GuangYuYunException("Chunk size must be between 64KB and 10MB");
        }
    }
}

