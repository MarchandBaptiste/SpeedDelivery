<?php

declare(strict_types=1);

namespace SpeedDelivery\Package;

use SpeedDelivery\Enum\PackageStatus;
use SpeedDelivery\Merchandise\Merchandise;

class Package
{
    public function __construct(
        private string $idPackage,
        private Merchandise $merchandise,
        private bool $isFragile,
        private PackageStatus $packageStatus,
    ) {}

    /**
     * Permet de récupérer le poid total d'un colis
     *
     * @return float Le poid total
     */
    public function getTotalWeight(): float
    {
        return $this->merchandise->getWeight();
    }

    /**
     * Permet de récupérer l'identifiant d'un colis
     *
     * @return string L'identifiant du colis
     */
    public function getIdPackage(): string
    {
        return $this->idPackage;
    }

    /**
     * Permet de récupérer une marchandise
     * 
     */
    public function getMerchandise(): Merchandise
    {
        return $this->merchandise;
    }

    /**
     * Permet de marquer un colis comme livré
     * 
     */
    public function markAsDelivered(): void
    {
        $this->packageStatus = PackageStatus::Livre;
    }

    /**
     * Permet de récupérer si un colis est fragile
     */
    public function isFragile(): bool
    {
        return $this->isFragile;
    }
}
