<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Listeners;

use Carbon\CarbonImmutable;
use Illuminate\Log\Events\MessageLogged;
use Maarheeze\CompassClient\CompassApi;
use Maarheeze\CompassClient\LastLoggedMessages;
use Maarheeze\CompassClient\LogLevelMap;
use Monolog\Level;
use Psr\Clock\ClockInterface;
use Throwable;

readonly class RecordLoggedMessage
{
    public function __construct(
        private ClockInterface $clock,
        private CompassApi $compassApi,
        private LastLoggedMessages $lastLoggedMessages,
        private LogLevelMap $logLevelMap,
    ) {
    }

    public function handle(MessageLogged $messageLogged): void
    {
        $alertLevel = $this->logLevelMap->alertLevel(Level::fromName($messageLogged->level));

        if ($alertLevel === null) {
            return;
        }

        try {
            $this->lastLoggedMessages->remember($alertLevel, CarbonImmutable::instance($this->clock->now()));
            $this->compassApi->requestInspectionAtMostOncePerMinute();
        } catch (Throwable) {
            return;
        }
    }
}
