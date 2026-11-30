<?php

declare(strict_types=1);

namespace SpeedDelivery\Vehicle;

interface Rechargeable
{
    public function rechargeBattery(): void;
}
