<?php

namespace GuangYuYun\Model;

/**
 * 文件下载响应结果
 */
class FileDownloadResponse
{
    private $success;
    private $message;
    private $filePath;
    private $totalSize;
    private $downloadedSize;
    private $fileId;
    private $completed;
    private $statusCode;

    public function __construct($success = false, $message = null)
    {
        $this->success = $success;
        $this->message = $message;
    }

    public function isSuccess()
    {
        return $this->success;
    }

    public function setSuccess($success)
    {
        $this->success = $success;
        return $this;
    }

    public function getMessage()
    {
        return $this->message;
    }

    public function setMessage($message)
    {
        $this->message = $message;
        return $this;
    }

    public function getFilePath()
    {
        return $this->filePath;
    }

    public function setFilePath($filePath)
    {
        $this->filePath = $filePath;
        return $this;
    }

    public function getTotalSize()
    {
        return $this->totalSize;
    }

    public function setTotalSize($totalSize)
    {
        $this->totalSize = $totalSize;
        return $this;
    }

    public function getDownloadedSize()
    {
        return $this->downloadedSize;
    }

    public function setDownloadedSize($downloadedSize)
    {
        $this->downloadedSize = $downloadedSize;
        return $this;
    }

    public function getFileId()
    {
        return $this->fileId;
    }

    public function setFileId($fileId)
    {
        $this->fileId = $fileId;
        return $this;
    }

    public function isCompleted()
    {
        return $this->completed;
    }

    public function setCompleted($completed)
    {
        $this->completed = $completed;
        return $this;
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }

    public function setStatusCode($statusCode)
    {
        $this->statusCode = $statusCode;
        return $this;
    }

    /**
     * 获取下载进度百分比
     */
    public function getProgressPercentage()
    {
        if ($this->totalSize === null || $this->totalSize <= 0) {
            return 0.0;
        }
        if ($this->downloadedSize === null) {
            return 0.0;
        }
        return (double)$this->downloadedSize / $this->totalSize * 100.0;
    }

    /**
     * 获取剩余字节数
     */
    public function getRemainingBytes()
    {
        if ($this->totalSize === null || $this->downloadedSize === null) {
            return null;
        }
        return max(0, $this->totalSize - $this->downloadedSize);
    }

    public function __toString()
    {
        return json_encode([
            'success' => $this->success,
            'message' => $this->message,
            'filePath' => $this->filePath,
            'totalSize' => $this->totalSize,
            'downloadedSize' => $this->downloadedSize,
            'fileId' => $this->fileId,
            'completed' => $this->completed,
            'statusCode' => $this->statusCode
        ]);
    }
}

