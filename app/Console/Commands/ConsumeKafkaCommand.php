<?php

namespace App\Console\Commands;

use App\KafkaHandlers\KafkaHandler;
use Illuminate\Console\Command;
use Junges\Kafka\Contracts\ConsumerMessage;
use Junges\Kafka\Facades\Kafka;

class ConsumeKafkaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:consume-kafka-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $consumer = Kafka::consumer(["io-delivery.order"])
            ->withConsumerGroupId('test-consumer-group')
            ->withBrokers('localhost:9092')
            ->subscribe(["io-delivery.order"])
            ->withHandler(new KafkaHandler())
//            ->withAutoCommit()
            ->build();

        $consumer->consume();


    }
}
