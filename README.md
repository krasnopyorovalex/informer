## Installation

You can install the package via composer:

```bash
composer require krasnopyorovalex/informer
```

## Usage

```php
// В контейнере настраиваем. Для Laravel:
$this->app->singleton(\Krasnopyorovalex\Informer\Informer::class, function () {
    $compassMessenger = new Compass(
        new CompassGroupConfig(
            new \Krasnopyorovalex\Informer\ValueObjects\Url(env('COMPASS_GROUP_URL')),
            new \Krasnopyorovalex\Informer\ValueObjects\Token(env('COMPASS_BOT_TOKEN'))
        )
    );
    
    $discordMessenger = new \Krasnopyorovalex\Informer\Messengers\Discord(
        new \Krasnopyorovalex\Informer\Configs\DiscordWebhookConfig(
            new \Krasnopyorovalex\Informer\ValueObjects\Url(env('DISCORD_WEBHOOK_URL'))
        )
    );
    
    $informer = new \Krasnopyorovalex\Informer\Informer(new \GuzzleHttp\Client());
    $informer->add($compassMessenger);
    $informer->add($discordMessenger);

    return $informer;
});

// в коде получаем через внедрение зависимости(DI) в конструкторе и вызываем
public function __construct(private readonly Krasnopyorovalex\Informer\Informer $informer) 
{
}

public function someMethod()
{
   // бизнес-логика...
   
   $payload = \Krasnopyorovalex\Informer\DataTransferObjects\Payload::fromArray([
        'title' => 'Сообщение из mw.ms.orders',
        'description' => 'description message 2'
    ]);
   
   $this->informer->send($payload);
   
   // или вызвать фасад для Laravel, чтобы не получать зависимость в конструкторе
   \Krasnopyorovalex\Informer\Facades\Informer::send($payload);
}

```

## Testing

```bash
composer test
```
