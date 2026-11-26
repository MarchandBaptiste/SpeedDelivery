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
     * @param float $declaredValue Le prix de la marchandise
     * @param float $vatRate Le taux de TVA
     * @return float Montant de la taxe
     */
    public function calculateTaxAmount(float $declaredValue, float $vatRate): float
    {
        return $declaredValue * (1 + $vatRate / 100);
    }
    
    /**
     * Permet de récupérer la fiche technique d'une marchandise
     *
     * @return string Fiche technique
     */
    public function getTechnicalDataSheet(string $reference, float $weightKg, float $volumeM3, float $declaredValue): string
    {
        $barcode = $this->barcode;
        $requiresCustomsDuties = $this->requiresCustomsDuties ? 'Oui' : 'Non';
        $vat = $this->calculateTaxAmount($declaredValue, $this->vatRate);
        return "La marchandise ayant pour référence : {$reference} ayant pour codeBarre : {$barcode} a besoin de droit de douane : {$requiresCustomsDuties} et a pour montant de taxe : {$vat}.";
    }
}
