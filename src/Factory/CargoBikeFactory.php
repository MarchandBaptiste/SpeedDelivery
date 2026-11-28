<?php
class CargoBikeFactory extends VehicleFactory
{
    private const MAX_LOAD_KG = 150.0;
    private const ENERGY_LEVEL = 100.0;

    public function createVehicle(string $registration): Vehicle
    {
        return new CargoBike(
            $registration,
            self::MAX_LOAD_KG,
            self::ENERGY_LEVEL,
            null
        );
    }
}
