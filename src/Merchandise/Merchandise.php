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
    abstract public function getTechnicalDataSheet(): string;

    public function getWeight(): float
    {
        return $this->weightKg;
    }
}
