<?php

namespace App\Service;

use Enqueue\Client\ProducerInterface;

class RabbitMQService
{
    private ProducerInterface $producer;

    public function __construct(ProducerInterface $producer)
    {
        $this->producer = $producer;
    }

    public function sendMessage(string $messageBody)
    {
        $this->producer->sendEvent('main_queue', $messageBody);
    }
}
