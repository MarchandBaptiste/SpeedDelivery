<?php

declare(strict_types=1);

namespace SpeedDelivery\Observe;

final class MaintenanceService implements Observe
{
    public function __construct(
        private array $receivedAlerts = [],
    ) {}

    /**
     * Permet de mettre jour la liste des alerts
     *
     * @return void
     */
    public function update(MaintenanceAlert $alert): void
    {
        $this->receivedAlerts[$alert->getVehicle()->getRegistration()] = $alert;
    }

    /**
     * Permet d'afficher les véhicules a réviser
     * 
     * @return void
     */
    public function report(): void
    {
        if ($this->receivedAlerts === []) {
            var_dump("Aucun véhicule à réviser.");
        }
        var_dump("Véhicules à réviser :");
        foreach ($this->receivedAlerts as $alert) {
            $vehicle = $alert->getVehicle();
            var_dump("Le véhicule : {$vehicle->getRegistration()} a une alert du type : {$alert->getType()->type}, {$alert->getMessage()}");
        }
    }
}
