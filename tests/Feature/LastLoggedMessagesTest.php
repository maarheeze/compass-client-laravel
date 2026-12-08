<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Tests\Feature;

use Carbon\CarbonImmutable;
use Maarheeze\CompassClient\AlertLevel;
use Maarheeze\CompassClient\LastLoggedMessages;
use Maarheeze\CompassClient\Tests\TestCase;

use function fake;

class LastLoggedMessagesTest extends TestCase
{
    public function testLastLoggedAtIsTheRememberedMomentOfTheLevel(): void
    {
        $alertLevel = fake()->randomElement(AlertLevel::cases());
        $loggedAt = CarbonImmutable::instance(fake()->dateTime())->startOfSecond();

        $lastLoggedMessages = $this->app->make(LastLoggedMessages::class);
        $lastLoggedMessages->remember($alertLevel, $loggedAt);

        $this->assertEquals($loggedAt, $lastLoggedMessages->lastLoggedAt($alertLevel));
    }

    public function testLastLoggedAtIsNullWhenOnlyAnotherLevelWasRemembered(): void
    {
        [$alertLevel, $otherAlertLevel] = fake()->randomElements(AlertLevel::cases(), 2);

        $lastLoggedMessages = $this->app->make(LastLoggedMessages::class);
        $lastLoggedMessages->remember($otherAlertLevel, CarbonImmutable::instance(fake()->dateTime()));

        $this->assertNull($lastLoggedMessages->lastLoggedAt($alertLevel));
    }
}
