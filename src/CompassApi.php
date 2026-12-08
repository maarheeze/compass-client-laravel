<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;

readonly class CompassApi
{
    private const string INSPECTION_REQUESTED_CACHE_KEY = 'compass-client.inspection_requested';
    private const int INSPECTION_REQUEST_INTERVAL_SECONDS = 60;

    public function __construct(
        private CacheRepository $cache,
        private CompassApiUrl $compassApiUrl,
        private HttpFactory $http,
        private SiteKey $siteKey,
        private int $timeoutSeconds,
    ) {
    }

    public function requestInspection(): void
    {
        $url = $this->compassApiUrl->url();

        if ($url === null) {
            return;
        }

        $siteKey = $this->siteKey->configured();

        if ($siteKey === null) {
            return;
        }

        try {
            $this->http
                ->withToken($siteKey)
                ->acceptJson()
                ->timeout($this->timeoutSeconds)
                ->post($url);
        } catch (ConnectionException) {
            return;
        }
    }

    public function requestInspectionAtMostOncePerMinute(): void
    {
        $isFirstRequestThisMinute = $this->cache->add(
            self::INSPECTION_REQUESTED_CACHE_KEY,
            true,
            self::INSPECTION_REQUEST_INTERVAL_SECONDS,
        );

        if (!$isFirstRequestThisMinute) {
            return;
        }

        $this->requestInspection();
    }
}
