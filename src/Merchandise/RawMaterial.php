<?php

declare(strict_types=1);

namespace SpeedDelivery\Merchandise;

use SpeedDelivery\Enum\BulkType;

class RawMaterial extends Merchandise
{
    public function __construct(
        string $reference,
        float $weightKg,
        float $volumeM3,
        float $declaredValue,
        private BulkType $bulkType,
        private string $conformityCertificate,
    ) {
        // sert à initialiser la partie héritée de l'objet
        parent::__construct($reference, $weightKg, $volumeM3, $declaredValue);
    }

    /**
     * Permet de vérifier l'étanchéité du certificat
     *
     * @return bool Oui ou non le certificat est bon
     */
    public function verifySealingCertificate(): bool
    {
        $certificate = trim($this->conformityCertificate);
        if ($certificate === '') {
            return false;
        }

        return match ($this->bulkType) {
            BulkType::Liquide => str_starts_with($certificate, 'SEAL-LIQ-'),
            BulkType::Solide => str_starts_with($certificate, 'SEAL-SOL-'),
            BulkType::Gaz => str_starts_with($certificate, 'SEAL-GAZ-')
        };
    }

    /**
     * Permet de récupérer la validité du certificat d'une marchandise
     *
     * @return string La validité du certificat
     */
    public function getTechnicalDataSheet(): string
    {
        $certificat = $this->verifySealingCertificate() ? 'oui' : 'non';
        return "La marchandise ayant pour référence : {$this->reference} a un un certificat valide : {$certificat}.";
    }
}
