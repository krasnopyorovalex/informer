<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\Contracts;

use Krasnopyorovalex\Informer\DataTransferObjects\Payload;

interface Messenger
{
    public function getBody(Payload $payload): string;

    public function getUrl(): string;

    public function getMethod(): string;

    public function getHeaders(): array;
}
