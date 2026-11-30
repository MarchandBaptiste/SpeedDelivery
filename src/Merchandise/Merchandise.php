<?php

declare(strict_types=1);

namespace SpeedDelivery\Merchandise;

abstract class Merchandise
{
    public function __construct(
        protected string $reference,
        protected float $weightKg,
        protected float $volumeM3,
        protected float $declaredValue,
    ) {}

    /**
     * Permet de récupérer la fiche technique d'une marchandise.
     *
     * @return string La fiche technique
     */
    public function getTechnicalDataSheet(): string
    {
        return "La marchandise ayant pour référence : {$this->reference} a un poids de {$this->weightKg} kg et un volume de {$this->volumeM3} m³. Sa valeur déclarée est de {$this->declaredValue} €.";
    }

    public function getWeight(): float
    {
        return $this->weightKg;
    }
}
