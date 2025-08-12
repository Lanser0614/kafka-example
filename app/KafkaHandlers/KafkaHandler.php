<?php

namespace App\KafkaHandlers;

use Illuminate\Support\Facades\Log;
use Junges\Kafka\Contracts\ConsumerMessage;
use Junges\Kafka\Contracts\MessageConsumer;

class KafkaHandler
{
    public function __invoke(ConsumerMessage $message, MessageConsumer $consumer): void
    {
        Log::debug('message', [
            'message' => $message->getBody(),
            'consumer' => $consumer->consumedMessagesCount(),
            'headers' => $message->getHeaders(),
        ]);

        // Handle your message here
    }
}
