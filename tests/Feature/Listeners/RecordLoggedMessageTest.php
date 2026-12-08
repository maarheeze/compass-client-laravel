<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Tests\Feature\Listeners;

use Carbon\CarbonImmutable;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Log\Events\MessageLogged;
use Maarheeze\CompassClient\AlertLevel;
use Maarheeze\CompassClient\LastLoggedMessages;
use Maarheeze\CompassClient\Listeners\RecordLoggedMessage;
use Maarheeze\CompassClient\Tests\TestCase;
use Psr\Clock\ClockInterface;
use Psr\Log\LogLevel;
use RuntimeException;
use Symfony\Component\Clock\MockClock;

use function fake;

class RecordLoggedMessageTest extends TestCase
{
    public function testHandleRemembersTheMomentOfAMessageAtItsAlertLevel(): void
    {
        $now = CarbonImmutable::instance(fake()->dateTime())->startOfSecond();
        $this->app->instance(ClockInterface::class, new MockClock($now));
        $this->setConfiguration('compass-client.log_levels', [LogLevel::ERROR => AlertLevel::CRITICAL]);

        $recordLoggedMessage = $this->app->make(RecordLoggedMessage::class);
        $recordLoggedMessage->handle(new MessageLogged(LogLevel::ERROR, fake()->sentence()));

        $lastLoggedMessages = $this->app->make(LastLoggedMessages::class);
        $this->assertEquals($now, $lastLoggedMessages->lastLoggedAt(AlertLevel::CRITICAL));
    }

    public function testHandleIgnoresAMessageWithoutAnAlertLevel(): void
    {
        $this->setConfiguration('compass-client.log_levels', [LogLevel::ERROR => AlertLevel::CRITICAL]);

        $recordLoggedMessage = $this->app->make(RecordLoggedMessage::class);
        $recordLoggedMessage->handle(new MessageLogged(LogLevel::WARNING, fake()->sentence()));

        $lastLoggedMessages = $this->app->make(LastLoggedMessages::class);
        $this->assertNull($lastLoggedMessages->lastLoggedAt(AlertLevel::CRITICAL));
    }

    public function testHandleIgnoresACacheThatFails(): void
    {
        $failingStore = new class extends ArrayStore {
            /**
             * @param string $key
             * @param mixed $value
             *
             * @return bool
             *
             * @phpcsSuppress SlevomatCodingStandard.TypeHints.ParameterTypeHint.MissingNativeTypeHint
             * @phpcsSuppress SlevomatCodingStandard.TypeHints.ReturnTypeHint.MissingNativeTypeHint
             */
            public function forever($key, $value)
            {
                throw new RuntimeException();
            }
        };
        $lastLoggedMessages = new LastLoggedMessages(new CacheRepository($failingStore));
        $this->app->instance(LastLoggedMessages::class, $lastLoggedMessages);
        $this->setConfiguration('compass-client.log_levels', [LogLevel::ERROR => AlertLevel::CRITICAL]);

        $recordLoggedMessage = $this->app->make(RecordLoggedMessage::class);
        $recordLoggedMessage->handle(new MessageLogged(LogLevel::ERROR, fake()->sentence()));

        $this->assertNull($lastLoggedMessages->lastLoggedAt(AlertLevel::CRITICAL));
    }
}
