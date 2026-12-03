<?php

declare(strict_types=1);

namespace SpeedDelivery\Factory;

use SpeedDelivery\Hub\LogisticsHub;
use SpeedDelivery\Vehicle\Vehicle;

abstract class VehicleFactory
{
    /**
     * Permet de crée un véhicule
     * 
     * @param string $registration L'imatriculation du véhicule a crée
     * @return Vehicle Le véhicule crée
     */
    abstract public function createVehicle(string $registration): Vehicle;

    /**
     * Permet d'ajouter un véhicule au hub logistic
     * 
     * @param string $registration L'imatriculation du véhicule a ajouter
     * @return Vehicle $vehicle Le véhicule qui vient d'être ajouté au hub
     */
    public function commissionVehicle(string $registration): Vehicle
    {
        $vehicle = $this->createVehicle($registration);
        LogisticsHub::getInstance()->addVehicle($vehicle);
        return $vehicle;
    }
}
