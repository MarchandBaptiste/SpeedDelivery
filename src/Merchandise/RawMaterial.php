<?php

declare(strict_types=1);

class RawMaterial
{
    public function __construct(
        protected BulkType $bulkType,
        protected string $conformityCertificate,
    ) {}
}
