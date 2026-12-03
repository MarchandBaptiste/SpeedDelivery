<?php

declare(strict_types=1);

namespace SpeedDelivery\Enum;

enum AlertType
{
    case LOW_ENERGY;
    case CRITICAL_EXCEPTION;
}
