<?php

declare(strict_types=1);
class DeliveryPerson
{
    public function __construct(
        private string $registrationNumber,
        private string $name,
        private array $authorizations = [],
    ) {}
}
