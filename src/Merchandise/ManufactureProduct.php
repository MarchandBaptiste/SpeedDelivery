<?php

declare(strict_types=1);

class ManufactureProduct extends Merchandise
{
    public function __construct(
        private string $barcode,
        private bool $requiresCustomsDuties,
        private float $vatRate
    ) {}

    /**
     * Permet de calculer le montant de la taxe
     * 
     * @return float Montant de la taxe
     */
    public function calculateTaxAmount(): float
    {
        return $this->declaredValue * (1 + $this->vatRate / 100);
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
}
