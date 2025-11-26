<?php

require_once "vendor/autoload.php";

use GuzzleHttp\Client;
use Krasnopyorovalex\Informer\Configs\CompassGroupConfig;
use Krasnopyorovalex\Informer\DataTransferObjects\Payload;
use Krasnopyorovalex\Informer\Informer;
use Krasnopyorovalex\Informer\Messengers\Compass;
use Krasnopyorovalex\Informer\ValueObjects\Token;
use Krasnopyorovalex\Informer\ValueObjects\Url;

Dotenv\Dotenv::createImmutable(__DIR__)->load();

$payload = Payload::fromArray([
    'title' => 'Сообщение из [PHP]',
    'description' => 'description message 2'
]);

$messenger = new Compass(
    new CompassGroupConfig(
        new Url(env('COMPASS_GROUP_URL')),
        new Token(env('COMPASS_BOT_TOKEN'))
    )
);


$informer = new Informer(new Client());
$informer->add($messenger);

try {
    $informer->send($payload);
} catch (\GuzzleHttp\Exception\GuzzleException $e) {}
