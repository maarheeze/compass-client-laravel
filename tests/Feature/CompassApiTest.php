<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\Request;
use Maarheeze\CompassClient\CompassApi;
use Maarheeze\CompassClient\CompassApiUrl;
use Maarheeze\CompassClient\Tests\TestCase;

use function fake;
use function sprintf;

class CompassApiTest extends TestCase
{
    public function testRequestInspectionAsksCompassToInspectTheSite(): void
    {
        $key = fake()->sha1();
        $url = fake()->url();
        $http = $this->app->make(HttpFactory::class);
        $http->fake();
        $compassApiUrl = $this->app->make(CompassApiUrl::class);
        $compassApiUrl->remember($url, CarbonImmutable::instance(fake()->dateTimeBetween('+1 hour', '+1 day')));
        $this->setConfiguration('compass-client.key', $key);

        $compassApi = $this->app->make(CompassApi::class);
        $compassApi->requestInspection();

        $http->assertSent(static function (Request $request) use ($key, $url): bool {
            return $request->method() === 'POST'
                && $request->url() === $url
                && $request->hasHeader('Authorization', sprintf('Bearer %s', $key));
        });
    }

    public function testRequestInspectionSendsNothingWithoutARememberedUrl(): void
    {
        $http = $this->app->make(HttpFactory::class);
        $http->fake();
        $this->setConfiguration('compass-client.key', fake()->sha1());

        $compassApi = $this->app->make(CompassApi::class);
        $compassApi->requestInspection();

        $http->assertNothingSent();
    }

    public function testRequestInspectionSendsNothingWithoutAKey(): void
    {
        $http = $this->app->make(HttpFactory::class);
        $http->fake();
        $compassApiUrl = $this->app->make(CompassApiUrl::class);
        $validUntil = CarbonImmutable::instance(fake()->dateTimeBetween('+1 hour', '+1 day'));
        $compassApiUrl->remember(fake()->url(), $validUntil);
        $this->setConfiguration('compass-client.key', null);

        $compassApi = $this->app->make(CompassApi::class);
        $compassApi->requestInspection();

        $http->assertNothingSent();
    }

    public function testRequestInspectionIgnoresACompassThatCannotBeReached(): void
    {
        $http = $this->app->make(HttpFactory::class);
        $http->fake(HttpFactory::failedConnection());
        $compassApiUrl = $this->app->make(CompassApiUrl::class);
        $validUntil = CarbonImmutable::instance(fake()->dateTimeBetween('+1 hour', '+1 day'));
        $compassApiUrl->remember(fake()->url(), $validUntil);
        $this->setConfiguration('compass-client.key', fake()->sha1());

        $compassApi = $this->app->make(CompassApi::class);
        $compassApi->requestInspection();

        $http->assertSentCount(1);
    }

    public function testRequestInspectionAtMostOncePerMinuteAsksCompassToInspectTheSite(): void
    {
        $http = $this->app->make(HttpFactory::class);
        $http->fake();
        $compassApiUrl = $this->app->make(CompassApiUrl::class);
        $validUntil = CarbonImmutable::instance(fake()->dateTimeBetween('+1 hour', '+1 day'));
        $compassApiUrl->remember(fake()->url(), $validUntil);
        $this->setConfiguration('compass-client.key', fake()->sha1());

        $compassApi = $this->app->make(CompassApi::class);
        $compassApi->requestInspectionAtMostOncePerMinute();

        $http->assertSentCount(1);
    }

    public function testRequestInspectionAtMostOncePerMinuteSendsNothingAgainWithinTheMinute(): void
    {
        $http = $this->app->make(HttpFactory::class);
        $http->fake();
        $compassApiUrl = $this->app->make(CompassApiUrl::class);
        $validUntil = CarbonImmutable::instance(fake()->dateTimeBetween('+1 hour', '+1 day'));
        $compassApiUrl->remember(fake()->url(), $validUntil);
        $this->setConfiguration('compass-client.key', fake()->sha1());

        $compassApi = $this->app->make(CompassApi::class);
        $compassApi->requestInspectionAtMostOncePerMinute();
        $compassApi->requestInspectionAtMostOncePerMinute();

        $http->assertSentCount(1);
    }
}
