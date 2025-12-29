<?php

namespace GuangYuYun\Model;

/**
 * Token请求参数
 */
class TokenRequest
{
    private $account;
    private $apiKey;
    private $expireTime;

    public function __construct($account = null, $apiKey = null, $expireTime = null)
    {
        $this->account = $account;
        $this->apiKey = $apiKey;
        $this->expireTime = $expireTime;
    }

    public function getAccount()
    {
        return $this->account;
    }

    public function setAccount($account)
    {
        $this->account = $account;
        return $this;
    }

    public function getApiKey()
    {
        return $this->apiKey;
    }

    public function setApiKey($apiKey)
    {
        $this->apiKey = $apiKey;
        return $this;
    }

    public function getExpireTime()
    {
        return $this->expireTime;
    }

    public function setExpireTime($expireTime)
    {
        $this->expireTime = $expireTime;
        return $this;
    }

    public function toArray()
    {
        return [
            'account' => $this->account,
            'apiKey' => $this->apiKey,
            'expireTime' => $this->expireTime
        ];
    }

    public function __toString()
    {
        return json_encode($this->toArray());
    }
}

