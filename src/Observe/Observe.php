<?php

declare(strict_types=1);

namespace SpeedDelivery\Observe;

interface Observe
{
    public function update(MaintenanceAlert $alert): void;
}
