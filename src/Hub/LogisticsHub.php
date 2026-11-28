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
    public function controlReceptionDock(): string
    {
        foreach ($this->receptionDock as $package) {
            $merchandise = $package->getMerchandise();
            if ($merchandise instanceof RawMaterial) {
                $certificat = $merchandise->verifySealingCertificate() ? 'oui' : 'non';
                return "La matière première possède un cetificat : {$certificat}";
            } elseif ($merchandise instanceof ManufactureProduct) {
                return "La marchandise ayant pour code bare : {$merchandise->getBarcode()}, a pour montant de taxe : {$merchandise->calculateTaxAmount()} ";
            } else {
                error_log("La marchandise est d'un type inconue");
            }
        }
    }
}
