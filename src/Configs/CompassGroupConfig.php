<?php

declare(strict_types=1);

namespace Krasnopyorovalex\Informer\Configs;

use Krasnopyorovalex\Informer\Contracts\Config;
use Krasnopyorovalex\Informer\DataTransferObjects\Payload;

final class CompassGroupConfig extends Config
{
    public function getBodyStructure(Payload $payload): array
    {
        return [
            'text' => sprintf('*%s*%s%s', $payload->title, PHP_EOL, $payload->description),
            'type' => 'text',
            'group_id' => env('COMPASS_GROUP_ID'),
        ];
    }
}
