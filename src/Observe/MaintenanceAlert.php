<?php

declare(strict_types=1);

namespace SpeedDelivery\Observe;

use SpeedDelivery\Vehicle\Vehicle;
use SpeedDelivery\Enum\AlertType;

abstract class MaintenanceAlert
{
    public function __construct(
        private Vehicle $vehicle,
        private AlertType $type,
        private string $message,
    ) {}

    /**
     * Permet de récupérer un véhicule
     *
     * @return Vehicle Le vehicule
     */
    public function getVehicle(): Vehicle
    {
        return $this->vehicle;
    }

    /**
     * Permet de récuperer le type d'alert
     * 
     * @return AlertType une des deux erreur de l'enum
     */
    public function getType(): AlertType
    {
        return $this->type;
    }

    /**
     * Permet de récuprer le message
     * 
     * @return string Message
     */
    public function getMessage(): string
    {
        return $this->message;
    }
}
