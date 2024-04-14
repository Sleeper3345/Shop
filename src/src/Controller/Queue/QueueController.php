<?php

namespace App\Controller\Queue;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use App\Service\RabbitMQService;
use Symfony\Component\Routing\Annotation\Route;

class QueueController extends AbstractController
{
    #[Route('/queue/send-message', name: 'queue_send_message')]
    public function sendMessage(RabbitMQService $rabbitMQService): Response
    {
        $message = 'Hello, RabbitMQ!';

        $rabbitMQService->sendMessage($message);

        return new Response('Message sent to RabbitMQ!');
    }
}
