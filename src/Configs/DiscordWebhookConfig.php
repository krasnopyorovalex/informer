<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\Configs;

use Krasnopyorovalex\Informer\Contracts\Config;
use Krasnopyorovalex\Informer\DataTransferObjects\Payload;

final class DiscordWebhookConfig extends Config
{
    public function getBodyStructure(Payload $payload): array
    {
        return [
            'json' => [
                'embeds' => [
                    [
                        'title' => $payload->title,
                        'description' => $payload->description,
                        'color' => env('DISCORD_COLOR', '16515271'),
                    ]
                ],
            ]
        ];
    }
}
