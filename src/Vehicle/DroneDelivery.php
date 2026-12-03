<?php

declare(strict_types=1);

namespace SpeedDelivery\Vehicle;

use SpeedDelivery\DeliveryPerson\DeliveryPerson;
use SpeedDelivery\Enum\Authorization;
use SpeedDelivery\Exception\InsufficientEnergyException;
use SpeedDelivery\Exception\LogisticsException;
use SpeedDelivery\Package\Package;

class DroneDelivery extends Vehicle implements Rechargeable
{
    public function __construct(
        string $registration,
        float $maxLoadKg,
        float $energyLevel,
        ?DeliveryPerson $assignedDeliveryPerson,
        private bool $strongWind,
    ) {
        parent::__construct(
            $registration,
            $maxLoadKg,
            $energyLevel,
            $assignedDeliveryPerson,
        );
    }

    public function getRequiredAuthorization(): Authorization
    {
        return Authorization::Licence_drone;
    }

    /**
     * Permet de faire le plien du drone
     * 
     * @return void
     */
    public function rechargeBattery(): void
    {
        $this->energyLevel = 100;
    }

    /**
     * Permet de validé ou non la livraison d'un colis en fonction de sa fragilité et de la météo
     * 
     * @param Package $package Le colis a vérifier
     * @return bool Oui ou non le colis peut être livré
     */
    public function badWeather(Package $package): bool
    {
        $fragile = $package->isFragile();
        if ($fragile && $this->strongWind) {
            return false;
        }
        return true;
    }

    public function makeTrip(float $distanceKm): void
    {
        if ($this->strongWind) {
            $needEnergy = 1 * $distanceKm;
        } else {
            $needEnergy = 0.5 * $distanceKm;
        }
        if ($this->energyLevel < $needEnergy) {
            throw new InsufficientEnergyException(
                "Le véhicule : {$this->registration} manque d'énergie pour effectuer la livraison."
            );
        }
        $this->energyLevel -= $needEnergy;
        foreach ($this->cargo as $package) {
            $package->markAsDelivered();
        }
        $this->cargo = [];
    }

    public function loadPackage(Package $package): void
    {
        if (!$this->badWeather($package)) {
            throw new LogisticsException(
                "Le colis {$package->getIdPackage()} est fragile et ne peut pas être livré par mauvais temps."
            );
        }
        // continue de vérifier la surcharge de poid
        parent::loadPackage($package);
    }

    /**
     * Permet de dire si y'a du vend ou non
     */
    public function setStrongWind(bool $strongWind): void
    {
        $this->strongWind = $strongWind;
    }
}
