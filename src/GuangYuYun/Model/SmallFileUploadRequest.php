<?php

namespace GuangYuYun\Model;

/**
 * 小文件上传请求参数
 */
class SmallFileUploadRequest
{
    private $file;
    private $authToken;

    public function __construct($file = null, $authToken = null)
    {
        $this->file = $file;
        $this->authToken = $authToken;
    }

    public function getFile()
    {
        return $this->file;
    }

    public function setFile($file)
    {
        $this->file = $file;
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

    public function __toString()
    {
        $fileName = $this->file ? basename($this->file) : 'null';
        $fileSize = $this->file && file_exists($this->file) ? filesize($this->file) : 0;
        return json_encode([
            'file' => $fileName,
            'fileSize' => $fileSize,
            'authToken' => $this->authToken
        ]);
    }
}

