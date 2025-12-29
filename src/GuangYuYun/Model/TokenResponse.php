<?php

namespace GuangYuYun\Model;

/**
 * Token响应结果
 */
class TokenResponse
{
    private $code;
    private $message;
    private $data;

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
     * 获取Token字符串（兼容字符串格式的响应）
     */
    public function getToken()
    {
        if (is_string($this->data)) {
            return $this->data;
        } elseif (is_array($this->data) && isset($this->data['token'])) {
            return $this->data['token'];
        } elseif (is_object($this->data) && isset($this->data->token)) {
            return $this->data->token;
        }
        return null;
    }

    /**
     * 获取过期时间（兼容TokenData格式的响应）
     */
    public function getExpireTime()
    {
        if (is_array($this->data) && isset($this->data['expireTime'])) {
            return $this->data['expireTime'];
        } elseif (is_object($this->data) && isset($this->data->expireTime)) {
            return $this->data->expireTime;
        }
        return null;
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

