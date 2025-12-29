<?php

namespace GuangYuYun\Exception;

/**
 * GuangYuYun SDK异常
 */
class GuangYuYunException extends \Exception
{
    private $code;
    private $fileIndex;

    public function __construct($message = "", $code = null, $fileIndex = null, \Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->code = $code;
        $this->fileIndex = $fileIndex;
    }

    public function getErrorCode()
    {
        return $this->code;
    }

    public function getFileIndex()
    {
        return $this->fileIndex;
    }

    public function __toString()
    {
        return __CLASS__ . ": [{$this->code}]: {$this->message} (fileIndex: {$this->fileIndex})\n";
    }
}

