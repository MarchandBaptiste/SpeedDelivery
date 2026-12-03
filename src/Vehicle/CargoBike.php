<?php

declare(strict_types=1);

namespace SpeedDelivery\Vehicle;

use SpeedDelivery\DeliveryPerson\DeliveryPerson;
use SpeedDelivery\Enum\Authorization;

class CargoBike extends Vehicle implements Rechargeable
{
    public function __construct(
        string $registration,
        float $maxLoadKg,
        float $energyLevel,
        ?DeliveryPerson $assignedDeliveryPerson,
    ) {
        parent::__construct(
            $registration,
            $maxLoadKg,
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
