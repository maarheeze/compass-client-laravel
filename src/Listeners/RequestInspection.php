<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient\Listeners;

use Illuminate\Foundation\Events\MaintenanceModeDisabled;
use Illuminate\Foundation\Events\MaintenanceModeEnabled;
use Maarheeze\CompassClient\CompassApi;

readonly class RequestInspection
{
    public function __construct(
        private CompassApi $compassApi,
    ) {
    }

    public function handle(MaintenanceModeDisabled|MaintenanceModeEnabled $maintenanceModeChanged): void
    {
        $this->compassApi->requestInspection();
    }
}
