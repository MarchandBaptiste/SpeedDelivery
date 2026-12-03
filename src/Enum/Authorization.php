<?php

declare(strict_types=1);

namespace SpeedDelivery\Enum;

enum Authorization
{
    case Permis_B;
    case Permis_poids_lourd;
    case Licence_drone;
    case Manutention_vrac;
}
