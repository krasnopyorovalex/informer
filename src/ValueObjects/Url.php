<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\ValueObjects;

use InvalidArgumentException;

final readonly class Url
{
    private string $url;

    public function __construct(string $url)
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException('Invalid passed URL');
        }

        $this->url = $url;
    }

    public function getUrl(): string
    {
        return $this->url;
    }
}
