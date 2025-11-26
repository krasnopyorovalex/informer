<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\ValueObjects;

final readonly class Token
{
    public function __construct(private string $value = '')
    {
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
