<?php

namespace GuangYuYun\Model;

/**
 * 大文件上传响应结果
 */
class LargeFileUploadResponse
{
    private $code;
    private $message;
    private $fileIndex;
    private $id;

    public function __construct($code = null, $message = null, $fileIndex = null, $id = null)
    {
        $this->code = $code;
        $this->message = $message;
        $this->fileIndex = $fileIndex;
        $this->id = $id;
    }

    public function getCode()
    {
        return $this->code;
    }

    public function setCode($code)
    {
        $this->code = $code;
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

    public function getFileIndex()
    {
        return $this->fileIndex;
    }

    public function setFileIndex($fileIndex)
    {
        $this->fileIndex = $fileIndex;
        return $this;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    /**
     * 判断请求是否成功
     */
    public function isSuccess()
    {
        return $this->code !== null && $this->code == 200;
    }

    /**
     * 获取当前上传的文件位置索引（字节）
     */
    public function getFileIndexAsLong()
    {
        if ($this->fileIndex === null) {
            return 0;
        }
        return (int)$this->fileIndex;
    }

    /**
     * 判断是否上传完成
     */
    public function isUploadComplete()
    {
        return $this->isSuccess() && $this->id !== null && !empty(trim($this->id));
    }

    public function __toString()
    {
        return json_encode([
            'code' => $this->code,
            'message' => $this->message,
            'fileIndex' => $this->fileIndex,
            'id' => $this->id
        ]);
    }
}

