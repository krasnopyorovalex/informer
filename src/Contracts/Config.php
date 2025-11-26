<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\Contracts;

use Krasnopyorovalex\Informer\DataTransferObjects\Payload;
use Krasnopyorovalex\Informer\ValueObjects\Token;
use Krasnopyorovalex\Informer\ValueObjects\Url;

abstract class Config
{
    public function __construct(private readonly Url $url, private readonly Token $token)
    {
    }

    public function getUrl(): string
    {
        return $this->url->getUrl();
    }

    public function getToken(): Token
    {
        return $this->token;
    }

    abstract public function getBodyStructure(Payload $payload): array;
}
