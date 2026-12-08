<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient;

use Monolog\Level;

use function array_key_exists;

readonly class LogLevelMap
{
    /**
     * @param array<string, AlertLevel> $alertLevelsByLogLevel
     */
    public function __construct(
        private array $alertLevelsByLogLevel,
    ) {
    }

    public function alertLevel(Level $messageLevel): ?AlertLevel
    {
        $closestLogLevel = null;

        foreach (Level::cases() as $logLevel) {
            if (!array_key_exists($logLevel->toPsrLogLevel(), $this->alertLevelsByLogLevel)) {
                continue;
            }

            if (!$logLevel->includes($messageLevel)) {
                continue;
            }

            if ($closestLogLevel !== null && $closestLogLevel->isHigherThan($logLevel)) {
                continue;
            }

            $closestLogLevel = $logLevel;
        }

        if ($closestLogLevel === null) {
            return null;
        }

        return $this->alertLevelsByLogLevel[$closestLogLevel->toPsrLogLevel()];
    }
}
