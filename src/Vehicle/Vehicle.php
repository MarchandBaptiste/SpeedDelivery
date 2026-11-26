<?php

abstract class Vehicle
{
    public function __construct(
        protected string $registration,
        protected float $maxLoadKg,
        protected float $energyLevel,
        protected DeliveryPerson $assignedDeliveryPerson,
        protected array $packages = [],
    ) {}

    /**
     * Permet d'assigner un livreur a un véhicule
     *
     * @param DeliveryPerson $deliveryPerson
     * @return void
     * @throws HabilitationManquanteException Si le livreur n'est pas qualifié
     */
    public function assignDeliveryPerson(DeliveryPerson $deliveryPerson): void
    {
        // On vérifie si le livreur a l'habilitation requise pour ce véhicule
        if (!$deliveryPerson->isQualifiedFor($this)) {
            throw new HabilitationManquanteException(
                "Le livreur {$deliveryPerson->getName()} n'est pas qualifié pour ce type de véhicule."
            );
        }

        $this->assignedDeliveryPerson = $deliveryPerson;
    }
}
