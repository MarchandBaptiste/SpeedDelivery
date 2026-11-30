<?php

declare(strict_types=1);

namespace SpeedDelivery\Merchandise;

class ManufactureProduct extends Merchandise
{
    public function __construct(
        string $reference,
        float $weightKg,
        float $volumeM3,
        float $declaredValue,
        private string $barcode,
        private bool $requiresCustomsDuties,
        private float $vatRate,
    ) {
        // sert à initialiser la partie héritée de l'objet
        parent::__construct($reference, $weightKg, $volumeM3, $declaredValue);
    }

    /**
     * Permet de calculer le montant de la taxe
     * 
     * @return float Montant de la taxe
     */
    public function calculateTaxAmount(): float
    {
        $total = $this->declaredValue * (1 + $this->vatRate / 100);
        return $total - $this->declaredValue;
    }

    /**
     * Permet de récupérer la fiche technique d'une marchandise
     *
     * @return string Fiche technique
     */
    public function getTechnicalDataSheet(): string
    {
        $requiresCustomsDuties = $this->requiresCustomsDuties ? 'Oui' : 'Non';
        return "La marchandise ayant pour référence : {$this->reference} ayant pour codeBarre : {$this->barcode} a besoin de droit de douane : {$requiresCustomsDuties} et a pour montant de taxe : {$this->calculateTaxAmount()}.";
    }

    public function getBarcode(): string
    {
        return $this->barcode;
    }
}
