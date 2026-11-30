<?php

declare(strict_types=1);

namespace SpeedDelivery\Observe;

abstract class MaintenanceService
{
    public function __construct(
        private array $receivedAlerts,
    ) {}

    /**
     * Permet de mettre jour la liste des alerts
     *
     * @return void
     */
    public function update(MaintenanceAlert $alert): void
    {
        array_push($this->receivedAlerts, $alert);
    }
}
