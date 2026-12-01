<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Tests\Feature\Http\Middleware;

use Composer\InstalledVersions;
use Illuminate\Http\Request;
use Maarheeze\CompassClient\Http\Middleware\IdentifyClient;
use Maarheeze\CompassClient\Http\RouteName;
use Maarheeze\CompassClient\Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;

use function fake;
use function route;

class IdentifyClientTest extends TestCase
{
    public function testHandleSendsTheClientVersion(): void
    {
        $clientVersion = fake()->semver();
        $identifyClient = $this->app->make(IdentifyClient::class, ['clientVersion' => $clientVersion]);

        $response = $identifyClient->handle(Request::create(fake()->url()), static function (): Response {
            return new Response();
        });

        $this->assertSame($clientVersion, $response->headers->get('X-Compass-Client'));
    }

    public function testHandleIdentifiesTheStatusWithTheInstalledVersion(): void
    {
        $key = fake()->sha1();
        $this->setConfiguration('compass-client.key', $key);

        $response = $this->withToken($key)->postJson(route(RouteName::STATUS));

        $response->assertHeader(
            'X-Compass-Client',
            InstalledVersions::getPrettyVersion('maarheeze/compass-client-laravel'),
        );
    }

    public function testHandleIdentifiesTheRefusalOfAnotherKey(): void
    {
        $this->setConfiguration('compass-client.key', fake()->unique()->sha1());

        $response = $this->withToken(fake()->unique()->sha1())->postJson(route(RouteName::STATUS));

        $response->assertHeader(
            'X-Compass-Client',
            InstalledVersions::getPrettyVersion('maarheeze/compass-client-laravel'),
        );
    }
}
