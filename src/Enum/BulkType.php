<?php

declare(strict_types=1);

namespace SpeedDelivery\Enum;

enum BulkType
{
    case Liquide;
    case Solide;
    case Gaz;
}
