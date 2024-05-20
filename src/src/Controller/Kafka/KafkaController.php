<?php

namespace App\Controller\Kafka;

use RdKafka\Conf;
use RdKafka\Producer;
use RdKafka\TopicConf;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class KafkaController extends AbstractController
{
    #[Route('/kafka', name: 'app_kafka')]
    public function index(): Response
    {
        return $this->render('kafka/kafka/index.html.twig', [
            'controller_name' => 'KafkaController',
        ]);
    }

    #[Route('/kafka/send', name: 'app_kafka_send')]
    public function send(Request $request): Response
    {
        $message = $this->sendToConsumer($request->query->get('message')) ? 'Сообщение успешно отправлено' : 'Ошибка отправки сообщения';

        return $this->render('kafka/send.html.twig', [
            'message' => $message,
        ]);
    }

    /**
     * @param string $message
     * @return bool
     */
    public function sendToConsumer(string $message): bool
    {
        $conf = new Conf();
        $conf->set('bootstrap.servers', 'host.docker.internal:9092');
        $conf->set('socket.timeout.ms', (string)50);
        $conf->set('queue.buffering.max.messages', (string)1000);
        $conf->set('max.in.flight.requests.per.connection', (string)1);

        $conf->set('statistics.interval.ms', (string)1000);

        $topicConf = new TopicConf();
        $topicConf->set('message.timeout.ms', (string) 30000);
        $topicConf->set('request.required.acks', (string) -1);
        $topicConf->set('request.timeout.ms', (string) 5000);

        $producer = new Producer($conf);

        $topic = $producer->newTopic('myFirstTopic', $topicConf);

        $topic->produce(RD_KAFKA_PARTITION_UA, 0, $message);

        $result = $producer->flush(10000);
        return $result === RD_KAFKA_RESP_ERR_NO_ERROR;
    }
}
