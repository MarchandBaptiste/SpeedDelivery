<?php

declare(strict_types=1);

namespace SpeedDelivery\Hub;

use SpeedDelivery\Merchandise\ManufactureProduct;
use SpeedDelivery\Merchandise\RawMaterial;
use SpeedDelivery\Package\Package;
use SpeedDelivery\Vehicle\Vehicle;

final class LogisticsHub
{
    private static ?self $instance = null; // L'attribut qui stockera l'instance unique
    private function __construct(
        private array $fleet = [],
        private array $receptionDock = [],
        private bool $strongWindWeather = false,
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

    private function __clone(): void {}

    /**
     * Permet d'ajouter un véhicule a la flote
     */
    public function addVehicle(Vehicle $vehicle): void
    {
        $this->fleet[] = $vehicle;
    }

    /**
     * Permet d'ajouter un colis au quai
     */
    public function addPackageToDock(Package $package): void
    {
        $this->receptionDock[] = $package;
    }

    /**
     * Permet de dire si y'a du vend ou non
     */
    public function setStrongWindWeather(bool $strongWind): void
    {
        $this->strongWindWeather = $strongWind;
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
