<?php

namespace Krasnopyorovalex\Informer\Tests;

use JsonException;
use PHPUnit\Framework\TestCase;
use Krasnopyorovalex\Informer\Configs\CompassGroupConfig;
use Krasnopyorovalex\Informer\Contracts\Messenger;
use Krasnopyorovalex\Informer\DataTransferObjects\Payload;
use Krasnopyorovalex\Informer\Messengers\Compass;
use Krasnopyorovalex\Informer\ValueObjects\Token;
use Krasnopyorovalex\Informer\ValueObjects\Url;

class MessengerTest extends TestCase
{
    private Messenger $messenger;

    public function setUp(): void
    {
        parent::setUp();
        $this->messenger = new Compass(
            new CompassGroupConfig(
                new Url('https://test.com'),
                new Token('776943a3-ff0c-40cd-bd6b-55e355c327d2')
            )
        );
    }

    /** @test
     * @throws JsonException
     */
    public function body_is_string(): void
    {
        $payload = Payload::fromArray([
            'title' => 'title message',
            'description' => 'description message'
        ]);

        $this->assertIsString($this->messenger->getBody($payload));
    }

    /** @test */
    public function headers_is_array(): void
    {
        $this->assertIsArray($this->messenger->getHeaders());
    }

    /** @test */
    public function config_contain_valid_url(): void
    {
        $this->assertIsString($this->messenger->getUrl());
    }
}
