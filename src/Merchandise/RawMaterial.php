<?php

declare(strict_types=1);

class RawMaterial
{
    public function __construct(
        protected BulkType $bulkType,
        protected string $conformityCertificate,
    ) {}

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
}
