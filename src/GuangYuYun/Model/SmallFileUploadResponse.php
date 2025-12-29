<?php

namespace GuangYuYun\Model;

/**
 * 小文件上传响应结果
 */
class SmallFileUploadResponse
{
    private $code;
    private $message;
    private $data; // 文件ID

    public function __construct($code = null, $message = null, $data = null)
    {
        $this->code = $code;
        $this->message = $message;
        $this->data = $data;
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

    public function getData()
    {
        return $this->data;
    }

    public function setData($data)
    {
        $this->data = $data;
        return $this;
    }

    /**
     * 获取文件ID（data字段的别名）
     */
    public function getFileId()
    {
        return $this->data;
    }

    /**
     * 判断请求是否成功
     */
    public function isSuccess()
    {
        return $this->code !== null && $this->code == 200;
    }

    public function __toString()
    {
        return json_encode([
            'code' => $this->code,
            'message' => $this->message,
            'data' => $this->data
        ]);
    }
}

