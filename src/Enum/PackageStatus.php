<?php

declare(strict_types=1);

namespace SpeedDelivery\Enum;

enum PackageStatus
{
    case En_attente;
    case En_transit;
    case Livre;
}
