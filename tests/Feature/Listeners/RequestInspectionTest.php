<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Tests\Feature\Listeners;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Events\MaintenanceModeEnabled;
use Illuminate\Http\Client\Factory as HttpFactory;
use Maarheeze\CompassClient\CompassApiUrl;
use Maarheeze\CompassClient\Listeners\RequestInspection;
use Maarheeze\CompassClient\Tests\TestCase;

use function fake;

class RequestInspectionTest extends TestCase
{
    public function testHandleAsksCompassToInspectTheSite(): void
    {
        $http = $this->app->make(HttpFactory::class);
        $http->fake();
        $compassApiUrl = $this->app->make(CompassApiUrl::class);
        $validUntil = CarbonImmutable::instance(fake()->dateTimeBetween('+1 hour', '+1 day'));
        $compassApiUrl->remember(fake()->url(), $validUntil);
        $this->setConfiguration('compass-client.key', fake()->sha1());

        $requestInspection = $this->app->make(RequestInspection::class);
        $requestInspection->handle(new MaintenanceModeEnabled());

        $http->assertSentCount(1);
    }
}
