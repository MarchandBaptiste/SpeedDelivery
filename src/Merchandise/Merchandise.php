<?php

declare(strict_types=1);
abstract class Merchandise
{
    public function __construct(
        protected string $reference,
        protected float $weightKg,
        protected float $volumeM3,
        protected float $declaredValue
    ) {}

    /**
     * Permet de récupérer la fiche technique d'une marchandise.
     *
     * @param string $reference La référence de la marchandise
     * @param float $weightKg Le poids de la marchandise en KG
     * @param float $volumeM3 Le volume de la marchandise en m3
     * @param float $declaredValue La valeur déclarée de la marchandise
     * @return string La fiche technique
     */
    public function getTechnicalDataSheet(string $reference, float $weightKg, float $volumeM3, float $declaredValue): string
    {
        return "La marchandise ayant pour référence : {$reference} a un poids de {$weightKg} kg et un volume de {$volumeM3} m³. Sa valeur déclarée est de {$declaredValue} €.";
    }

    public function getWeight(): float
    {
        return $this->weightKg;
    }
}
