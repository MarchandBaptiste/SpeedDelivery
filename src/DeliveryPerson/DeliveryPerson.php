<?php

declare(strict_types=1);

namespace SpeedDelivery\DeliveryPerson;

use SpeedDelivery\Enum\Authorization;

class DeliveryPerson
{
    public function __construct(
        private string $registrationNumber,
        private string $name,
        private array $authorizations = [],
    ) {}

    /**
     * Permet de récupérer le nom du livreur
     *
     * @return string Le nom du livreur
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Permet de vérifier si le livreur possède une habilitation
     *
     * @param Authorization $authorization Habilitation a vérifier
     * @return bool Vrai si le livreur possède l'habilitation
     */
    public function hasAuthorization(Authorization $authorization): bool
    {
        return in_array($authorization, $this->authorizations, true);
    }
}
