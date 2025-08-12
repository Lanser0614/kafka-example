<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Junges\Kafka\Facades\Kafka;
use Junges\Kafka\Message\Message;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $message = new Message(
        topicName: 'io-delivery.order',
        headers: [
            'timestamp' => now()->timestamp,
            'source' => 'laravel-app',
            'version' => '1.0',
            'eventName' => "DeliveryOrderUpdated"
        ],
        body: [
            'parentDeliveryId' => null,
            'customer' => [
                'phone' => '+998000000000',
                'type' => 'regular',
                'id' => '6671d9db-a8dd-11e9-80e9-d8d38565926f',
                'name' => 'Гость',
            ],
            'deliveryPoint' => [
                'coordinates' => [
                    'latitude' => 41.296990800028,
                    'longitude' => 69.2497955
                ],
                'address' => [
                    'street' => [
                        'id' => 'f8aaf1ec-8f46-907f-9357-e4c27bab5f78',
                        'name' => '----------',
                        'city' => [
                            'id' => 'b090de0b-8550-6e17-70b2-bbba152bcbd3',
                            'name' => 'Москва'
                        ]
                    ],
                ],
            ],
            'status' => 'Cancelled',
            'cancelInfo' => [
                'whenCancelled' => '2025-08-12 13:22:57.492',
                'cause' => [
                    'id' => '510a6ede-41a9-a8d4-c009-2cef53563983',
                    'name' => 'Изменение заказа'
                ],
                'comment' => null
            ],
            'courierInfo' => null,
            'completeBefore' => '2025-08-12 13:56:57.017',
            'whenCreated' => '2025-08-12 13:21:58.566',
            'whenConfirmed' => '2025-08-12 13:21:58.566',
            'whenPrinted' => null,
            'whenCookingCompleted' => null,
            'whenSended' => null,
            'whenDelivered' => null,
            'comment' => 'IT otdeldan Test qabul qilinmasin!!!',
            'problem' => null,
            'operator' => null,
            'marketingSource' => null,
            'deliveryDuration' => 35,
            'indexInCourierRoute' => null,
            'cookingStartTime' => '2025-08-12 13:21:58.566',
            'isDeleted' => false,
            'whenReceivedByApi' => '2025-08-12 08:21:57.083',
            'sum' => 0,
            'number' => 19134,
            'sourceKey' => 'bellissimouz',
            'items' => [
                [
                    'type' => 'Product',
                    'product' => [
                        'id' => '3a9e1b1a-9327-4c6c-959f-a2981565baaa',
                        'name' => 'Синнамон Роллы 8 шт'
                    ],
                    'codes' => null,
                    'price' => 15000,
                    'cost' => 15000,
                ]
            ],
            'combos' => [],
            'payments' => [
                [
                    'paymentType' => [
                        'id' => '09322f46-578a-d210-add7-eec222a08871',
                        'name' => 'Наличные',
                        'kind' => 'Cash'
                    ],
                    'sum' => 15000,
                    'isPreliminary' => false,
                    'isExternal' => true,
                    'isProcessedExternally' => false,
                    'isFiscalizedExternally' => false,
                    'isPrepay' => false
                ]
            ],
            'tips' => [],
            'discounts' => [],
            'orderType' => [
                'id' => '76067ea3-356f-eb93-9d14-1fa00d082c4e',
                'name' => 'Доставка курьером',
                'orderServiceType' => 'DeliveryByCourier'
            ]
        ]
    );

    $producer = Kafka::publish(config('kafka.brokers'))->onTopic('io-delivery.order')->withMessage($message);

    $producer->send();

    Log::info("Message sent to Kafka topic: io-delivery.order", $message->getBody());

    return true;
});
