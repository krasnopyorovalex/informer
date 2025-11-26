<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\DataTransferObjects;

final class Payload
{
    public string $title;
    public string $description;

    private function __construct()
    {
    }

    public static function fromArray(array $data): self
    {
        $payload = new self();

        foreach ($data as $key => $value) {
            if (property_exists($payload, $key)) {
                $payload->{$key} = $value;
            }
        }

        return $payload;
    }
}
