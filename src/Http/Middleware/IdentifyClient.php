<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

readonly class IdentifyClient
{
    private const string HEADER = 'X-Compass-Client';

    public function __construct(
        private string $clientVersion,
    ) {
    }

    /**
     * @param Closure(Request): Response $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $response->headers->set(self::HEADER, $this->clientVersion);

        return $response;
    }
}
