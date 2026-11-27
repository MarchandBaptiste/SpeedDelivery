<?php

abstract class Vehicle
{
    public function __construct(
        protected string $registration,
        protected float $maxLoadKg,
        protected float $energyLevel,
        protected DeliveryPerson $assignedDeliveryPerson,
        protected array $cargo = [],
    ) {}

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
        if (!$deliveryPerson->hasAuthorization($required)) {
            throw new MissingAuthorizationException(
                "Le livreur {$deliveryPerson->name} n'a pas l'habilitation {$required->value}."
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
        foreach ($this->cargo as $packageCharged){
            $totalWeight += $packageCharged->getTotalWeight($this);;
        }
        if ($this->maxLoadKg < ($totalWeight + $package->getTotalWeight())) {
            throw new VehicleOverloadException(
                "Le colis : {$package->reference} est trop lourd pour ce véhicule."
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
            $package->markAsDelivred();
        }
        $this->cargo = [];
    }
}
