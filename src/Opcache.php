<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient;

use ErrorException;

use function function_exists;
use function opcache_get_status;

class Opcache
{
    public function enabled(): ?bool
    {
        if (!function_exists('opcache_get_status')) {
            return false;
        }

        try {
            $opcacheStatus = opcache_get_status(false);
        } catch (ErrorException) {
            return null;
        }

        if ($opcacheStatus === false) {
            return false;
        }

        return $opcacheStatus['opcache_enabled'] === true;
    }
}
