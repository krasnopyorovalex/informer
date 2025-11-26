<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\Messengers;

use JsonException;
use Krasnopyorovalex\Informer\Contracts\Config;
use Krasnopyorovalex\Informer\Contracts\Messenger;
use Krasnopyorovalex\Informer\DataTransferObjects\Payload;

final readonly class Compass implements Messenger
{
    public function __construct(private Config $config)
    {
    }

    /**
     * @throws JsonException
     */
    public function getBody(Payload $payload): string
    {
        return json_encode($this->config->getBodyStructure($payload), JSON_THROW_ON_ERROR);
    }

    public function getUrl(): string
    {
        return $this->config->getUrl();
    }

    public function getMethod(): string
    {
        return 'POST';
    }

    public function getHeaders(): array
    {
        return [
            'Authorization' => sprintf('Bearer=%s', $this->config->getToken()),
        ];
    }
}
