<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Tests\Feature;

use Maarheeze\CompassClient\AlertLevel;
use Maarheeze\CompassClient\LogLevelMap;
use Maarheeze\CompassClient\Tests\TestCase;
use Monolog\Level;
use Psr\Log\LogLevel;

class LogLevelMapTest extends TestCase
{
    public function testAlertLevelIsTheLevelOfTheEntryAtTheMessageLevel(): void
    {
        $logLevelMap = new LogLevelMap([LogLevel::ERROR => AlertLevel::CRITICAL]);

        $alertLevel = $logLevelMap->alertLevel(Level::Error);

        $this->assertSame(AlertLevel::CRITICAL, $alertLevel);
    }

    public function testAlertLevelIsTheLevelOfAnEntryBelowTheMessageLevel(): void
    {
        $logLevelMap = new LogLevelMap([LogLevel::ERROR => AlertLevel::CRITICAL]);

        $alertLevel = $logLevelMap->alertLevel(Level::Emergency);

        $this->assertSame(AlertLevel::CRITICAL, $alertLevel);
    }

    public function testAlertLevelIsTheLevelOfTheClosestEntryAtOrBelowTheMessageLevel(): void
    {
        $logLevelMap = new LogLevelMap([
            LogLevel::ERROR => AlertLevel::CRITICAL,
            LogLevel::WARNING => AlertLevel::WARNING,
        ]);

        $alertLevel = $logLevelMap->alertLevel(Level::Critical);

        $this->assertSame(AlertLevel::CRITICAL, $alertLevel);
    }

    public function testAlertLevelIsNullForAMessageBelowEveryEntry(): void
    {
        $logLevelMap = new LogLevelMap([LogLevel::ERROR => AlertLevel::CRITICAL]);

        $alertLevel = $logLevelMap->alertLevel(Level::Warning);

        $this->assertNull($alertLevel);
    }
}
