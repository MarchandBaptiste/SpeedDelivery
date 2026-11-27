<?php

declare(strict_types=1);
class Van extends Vehicle implements Thermal
{
    public function __construct(
        private float $storageVolume,
    ) {}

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
