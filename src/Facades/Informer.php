<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\Facades;

use Krasnopyorovalex\Informer\DataTransferObjects\Payload;

/**
 * Facade for Laravel
 *
 * Usage:
 *      $payload = \Krasnopyorovalex\Informer\DataTransferObjects\Payload::fromArray(['title' => 'some title', 'description' => 'some desc text'])
 *      \Krasnopyorovalex\Informer\Facades\Informer::send($payload)
 */
final class Informer
{
    public static function send(Payload $payload): void
    {
        app(\Krasnopyorovalex\Informer\Informer::class)->send($payload);
    }
}
