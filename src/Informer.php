<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Request;
use Krasnopyorovalex\Informer\Contracts\Messenger;
use Krasnopyorovalex\Informer\DataTransferObjects\Payload;

final class Informer
{
    public function __construct(private readonly Client $httpClient)
    {
    }

    /**
     * @var Messenger[]
     */
    private array $messengers = [];

    public function add(Messenger $messenger): void
    {
        $this->messengers[] = $messenger;
    }

    /**
     * @throws GuzzleException
     */
    public function send(Payload $payload): void
    {
        foreach ($this->messengers as $messenger) {
            $this->httpClient->send(
                new Request(
                    method: $messenger->getMethod(),
                    uri: $messenger->getUrl(),
                    headers: $messenger->getHeaders(),
                    body: $messenger->getBody($payload)
                )
            );
        }
    }
}
