<?php

declare(strict_types=1);

namespace SpeedDelivery\Vehicle;

use SpeedDelivery\DeliveryPerson\DeliveryPerson;
use SpeedDelivery\Enum\Authorization;
use SpeedDelivery\Exception\InsufficientEnergyException;
use SpeedDelivery\Exception\MissingAuthorizationException;
use SpeedDelivery\Exception\VehicleOverloadException;
use SpeedDelivery\Package\Package;

abstract class Vehicle
{
    public function __construct(
        protected string $registration,
        protected float $maxLoadKg,
        protected float $energyLevel,
        protected ?DeliveryPerson $assignedDeliveryPerson,
        protected array $cargo = [],
    ) {}

    /**
     * Permet de récupérer l'habilitation pour ce véhicule
     *
     * @return Authorization L'habilitation ou null pour CargoBike
     */
    abstract public function getRequiredAuthorization(): ?Authorization;

    /**
     * Permet d'assigner un livreur a un véhicule
     *
     * @param DeliveryPerson $deliveryPerson
     * @return void
     * @throws MissingAuthorizationException Si le livreur n'est pas qualifié
     */
    public function assignDeliveryPerson(DeliveryPerson $deliveryPerson): void
    {
        $required = $this->getRequiredAuthorization();
        if ($required !== null && !$deliveryPerson->hasAuthorization($required)) {
            throw new MissingAuthorizationException(
                "Le livreur {$deliveryPerson->getName()} n'a pas l'habilitation {$required->name}."
            );
        }
        $this->assignedDeliveryPerson = $deliveryPerson;
    }

    /**
     * Permet d'assigner un colis a un véhicule
     *
     * @param Package $package Colis à charger
     * @return void
     * @throws VehicleOverloadException Si le colis est trop lourd
     */
    public function loadPackage(Package $package): void
    {
        $totalWeight = 0.0;
        foreach ($this->cargo as $packageCharged) {
            $totalWeight += $packageCharged->getTotalWeight();
        }
        if ($this->maxLoadKg < ($totalWeight + $package->getTotalWeight())) {
            throw new VehicleOverloadException(
                "Le colis : {$package->getIdPackage()} est trop lourd pour ce véhicule."
            );
        }
        array_push($this->cargo, $package);
    }

    /**
     * Permet d'assigner une livraison a un véhicule
     *
     * @param float $distanceKm Distance de livraison
     * @return void
     * @throws InsufficientEnergyException Si le véhicule n'a pas suffisament d'énergie
     */
    public function makeTrip(float $distanceKm): void
    {
        $needEnergy = 0.5 * $distanceKm;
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

    public function getEnergyLevel(): float
    {
        return $this->energyLevel;
    }
    public function getRegistration(): string
    {
        return $this->registration;
    }
}
