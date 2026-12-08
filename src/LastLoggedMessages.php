<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

use function is_string;
use function sprintf;

readonly class LastLoggedMessages
{
    private const string CACHE_KEY_FORMAT = 'compass-client.last_logged_at.%s';

    public function __construct(
        private CacheRepository $cache,
    ) {
    }

    public function lastLoggedAt(AlertLevel $alertLevel): ?CarbonImmutable
    {
        $lastLoggedAt = $this->cache->get(sprintf(self::CACHE_KEY_FORMAT, $alertLevel->value));

        if (!is_string($lastLoggedAt)) {
            return null;
        }

        return CarbonImmutable::parse($lastLoggedAt);
    }

    public function remember(AlertLevel $alertLevel, CarbonImmutable $loggedAt): void
    {
        $this->cache->forever(sprintf(self::CACHE_KEY_FORMAT, $alertLevel->value), $loggedAt->toIso8601String());
    }
}
