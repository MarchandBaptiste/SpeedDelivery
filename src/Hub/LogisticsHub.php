<?php

declare(strict_types=1);
class LogisticsHub
{
    private static ?self $instance = null; // L'attribut qui stockera l'instance unique
    function __construct(
        private array $fleet = [],
        private array $receptionDock = [],
        private bool $strongWindWeather,
        private array $observes = [],
    ) {}

    /**
     * La méthode statique qui permet d'instancier ou de récupérer l'instance unique
     **/
    public static function getInstance(): LogisticsHub
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Permet de controler la list de reception
     */
    public function controlReceptionDock(): array
    {
        $rapports = [];
        foreach ($this->receptionDock as $package) {
            $merchandise = $package->getMerchandise();
            if ($merchandise instanceof RawMaterial) {
                $certificat = $merchandise->verifySealingCertificate() ? 'oui' : 'non';
                $rapports[] = "Colis {$package->getIdPackage()} : certificat valide : {$certificat}";
            } elseif ($merchandise instanceof ManufactureProduct) {
                $rapports[] = "Colis {$package->getIdPackage()} : code-barres {$merchandise->getBarcode()}, taxe {$merchandise->calculateTaxAmount()} €";
            } else {
                $rapports[] = "Colis {$package->getIdPackage()} : type inconnu";
            }
        }
        return $rapports;
    }
}
