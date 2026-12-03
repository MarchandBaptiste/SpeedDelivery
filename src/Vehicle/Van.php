<?php

declare(strict_types=1);

namespace SpeedDelivery\Vehicle;

use SpeedDelivery\DeliveryPerson\DeliveryPerson;
use SpeedDelivery\Enum\Authorization;

class Van extends Vehicle implements Thermal
{
    public function __construct(
        string $registration,
        float $maxLoadKg,
        float $energyLevel,
        ?DeliveryPerson $assignedDeliveryPerson,
        private float $storageVolume,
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
        return Authorization::Permis_B;
    }

    /**
     * Permet de faire le plien du van
     * 
     * @return void
     */
    public function fillUp(): void
    {
        $this->energyLevel = 100;
    }
}
