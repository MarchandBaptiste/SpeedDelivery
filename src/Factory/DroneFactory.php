<?php
class DroneFactory extends VehicleFactory
{
    private const MAX_LOAD_KG = 50.0;
    private const ENERGY_LEVEL = 100.0;
    private const STRONG_WIND = false;

    public function createVehicle(string $registration): Vehicle
    {
        return new DroneDelivery(
            $registration,
            self::MAX_LOAD_KG,
            self::ENERGY_LEVEL,
            null,
            self::STRONG_WIND
        );
    }
}
