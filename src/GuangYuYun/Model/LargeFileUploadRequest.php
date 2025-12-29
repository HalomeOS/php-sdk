<?php

namespace GuangYuYun\Model;

/**
 * 大文件上传请求参数
 */
class LargeFileUploadRequest
{
    private $fileName;
    private $fileMd5;
    private $fileSize;
    private $fileStartIndex;
    private $authToken;
    private $notificationLink;
    private $fileData;

    public function __construct()
    {
    }

    public function getFileName()
    {
        return $this->fileName;
    }

    public function setFileName($fileName)
    {
        $this->fileName = $fileName;
        return $this;
    }

    public function getFileMd5()
    {
        return $this->fileMd5;
    }

    public function setFileMd5($fileMd5)
    {
        $this->fileMd5 = $fileMd5;
        return $this;
    }

    public function getFileSize()
    {
        return $this->fileSize;
    }

    public function setFileSize($fileSize)
    {
        $this->fileSize = $fileSize;
        return $this;
    }

    public function getFileStartIndex()
    {
        return $this->fileStartIndex;
    }

    public function setFileStartIndex($fileStartIndex)
    {
        $this->fileStartIndex = $fileStartIndex;
        return $this;
    }

    public function getAuthToken()
    {
        return $this->authToken;
    }

    public function setAuthToken($authToken)
    {
        $this->authToken = $authToken;
        return $this;
    }

    public function getNotificationLink()
    {
        return $this->notificationLink;
    }

    public function setNotificationLink($notificationLink)
    {
        $this->notificationLink = $notificationLink;
        return $this;
    }

    public function getFileData()
    {
        return $this->fileData;
    }

    public function setFileData($fileData)
    {
        $this->fileData = $fileData;
        return $this;
    }

    public function __toString()
    {
        return json_encode([
            'fileName' => $this->fileName,
            'fileMd5' => $this->fileMd5,
            'fileSize' => $this->fileSize,
            'fileStartIndex' => $this->fileStartIndex,
            'authToken' => $this->authToken,
            'notificationLink' => $this->notificationLink,
            'fileDataSize' => $this->fileData ? strlen($this->fileData) : 0
        ]);
    }
}

