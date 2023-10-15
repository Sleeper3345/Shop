<?php

namespace App\Message;

/**
 * Class MyMessage
 * @package App\Message
 */
class MyMessage
{
    protected $message;
    public function __construct(string $message)
    {
        $this->message = $message;
    }
    public function getMessage()
    {
        return $this->message;
    }
}
