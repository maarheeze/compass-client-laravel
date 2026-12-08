<?php

declare(strict_types=1);

namespace Maarheeze\CompassClient;

enum AlertLevel: string
{
    case CRITICAL = 'critical';
    case NOTICE = 'notice';
    case WARNING = 'warning';
}
