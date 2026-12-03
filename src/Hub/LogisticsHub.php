<?php

declare(strict_types=1);

namespace SpeedDelivery\Hub;

use SpeedDelivery\Exception\LogisticsException;
use SpeedDelivery\Merchandise\ManufactureProduct;
use SpeedDelivery\Merchandise\RawMaterial;
use SpeedDelivery\Package\Package;
use SpeedDelivery\Vehicle\Vehicle;
use SpeedDelivery\Vehicle\DroneDelivery;
use SpeedDelivery\Observe\Observe;
use SpeedDelivery\Observe\MaintenanceAlert;
use SpeedDelivery\Enum\AlertType;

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
        foreach ($this->fleet as $vehicle) {
            if ($vehicle instanceof DroneDelivery) {
                $vehicle->setStrongWind($strongWind);
            }
        }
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
                $rapports[] = "Colis {$package->getIdPackage()} : certificat valide : {$certificat}`\n";
            } elseif ($merchandise instanceof ManufactureProduct) {
                $rapports[] = "Colis {$package->getIdPackage()} : code-barres {$merchandise->getBarcode()}, taxe {$merchandise->calculateTaxAmount()} €\n";
            } else {
                $rapports[] = "Colis {$package->getIdPackage()} : type inconnu\n";
            }
        }
        return $rapports;
    }

    /**
     * Permet d'ajouter un véhicule a la liste
     */
    public function attach(Observe $observe): void
    {
        $this->observes[] = $observe;
    }

    /**
     * Permet de supprimer un véhicule de la liste
     */
    public function detach(Observe $observe): void
    {
        foreach ($this->observes as $key => $item) {
            if ($item === $observe) {
                unset($this->observes[$key]);
            }
        }
    }

    /**
     * Permet de cree les notifications
     */
    private function notifyObserve(MaintenanceAlert $alert): void
    {
        foreach ($this->observes as $observe) {
            $observe->update($alert);
        }
    }

    /**
     * Permet de vérifier le niveau d'energie et de lever l'exception LOW_ENERGY
     */
    public function checkEnergy(): void
    {
        foreach ($this->fleet as $vehicle) {
            if ($vehicle->getEnergyLevel() < 15.0) {
                $this->notifyObserve(new MaintenanceAlert(
                    $vehicle,
                    AlertType::LOW_ENERGY,
                    "Énergie basse : {$vehicle->getEnergyLevel()} %",
                ));
            }
        }
    }

    /**
     * Permet de lever l'exception CRITICAL_EXCEPTION
     */
    public function reportCriticalException(Vehicle $vehicle, LogisticsException $exception): void
    {
        $this->notifyObserve(new MaintenanceAlert(
            $vehicle,
            AlertType::CRITICAL_EXCEPTION,
            $exception->getMessage(),
        ));
    }
}
