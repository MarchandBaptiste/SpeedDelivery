<?php

declare(strict_types=1);
class CargoBike extends Vehicle implements Rechargeable
{
    public function __construct(
        string $registration,
        float $maxLoadKg,
        float $energyLevel,
        DeliveryPerson $assignedDeliveryPerson,
    ) {
        parent::__construct(
            $registration,
            $maxLoadKg = 150.0,
            $energyLevel,
            $assignedDeliveryPerson,
        );
    }

    public function getRequiredAuthorization(): ?Authorization
    {
        return null;
    }

    /**
     * Permet de faire le plien du vélo
     * 
     * @return void
     */
    public function rechargeBattery(): void
    {
        $this->energyLevel = 100;
    }
}
