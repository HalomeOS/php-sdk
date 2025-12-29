<?php

namespace GuangYuYun\Model;

/**
 * 文件下载请求参数
 */
class FileDownloadRequest
{
    private $fileId;
    private $authToken;
    private $outputPath;
    private $startByte;
    private $endByte;
    private $chunkSize;
    private $resumeEnabled;

    public function __construct($fileId = null, $authToken = null, $outputPath = null)
    {
        $this->fileId = $fileId;
        $this->authToken = $authToken;
        $this->outputPath = $outputPath;
        $this->resumeEnabled = true;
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

    public function getAuthToken()
    {
        return $this->authToken;
    }

    public function setAuthToken($authToken)
    {
        $this->authToken = $authToken;
        return $this;
    }

    public function getOutputPath()
    {
        return $this->outputPath;
    }

    public function setOutputPath($outputPath)
    {
        $this->outputPath = $outputPath;
        return $this;
    }

    public function getStartByte()
    {
        return $this->startByte;
    }

    public function setStartByte($startByte)
    {
        $this->startByte = $startByte;
        return $this;
    }

    public function getEndByte()
    {
        return $this->endByte;
    }

    public function setEndByte($endByte)
    {
        $this->endByte = $endByte;
        return $this;
    }

    public function getChunkSize()
    {
        return $this->chunkSize;
    }

    public function setChunkSize($chunkSize)
    {
        $this->chunkSize = $chunkSize;
        return $this;
    }

    public function isResumeEnabled()
    {
        return $this->resumeEnabled;
    }

    public function setResumeEnabled($resumeEnabled)
    {
        $this->resumeEnabled = $resumeEnabled;
        return $this;
    }

    public function __toString()
    {
        return json_encode([
            'fileId' => $this->fileId,
            'authToken' => $this->authToken,
            'outputPath' => $this->outputPath,
            'startByte' => $this->startByte,
            'endByte' => $this->endByte,
            'chunkSize' => $this->chunkSize,
            'resumeEnabled' => $this->resumeEnabled
        ]);
    }
}

