<?php

declare(strict_types=1);

namespace SpeedDelivery\Factory;

use SpeedDelivery\Vehicle\Van;
use SpeedDelivery\Vehicle\Vehicle;

class VanFactory extends VehicleFactory
{
    private const MAX_LOAD_KG = 1000.0;
    private const ENERGY_LEVEL = 100.0;
    private const STORAGE_VOLUME_M3 = 12.0;

    public function createVehicle(string $registration): Vehicle
    {
        return new Van(
            $registration,
            self::MAX_LOAD_KG,
            self::ENERGY_LEVEL,
            null,
            self::STORAGE_VOLUME_M3
        );
    }
}
