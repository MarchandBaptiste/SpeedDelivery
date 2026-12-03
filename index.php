<?php

declare(strict_types=1);

use SpeedDelivery\DeliveryPerson\DeliveryPerson;
use SpeedDelivery\Enum\Authorization;
use SpeedDelivery\Enum\BulkType;
use SpeedDelivery\Enum\PackageStatus;
use SpeedDelivery\Exception\LogisticsException;
use SpeedDelivery\Factory\CargoBikeFactory;
use SpeedDelivery\Factory\DroneFactory;
use SpeedDelivery\Factory\VanFactory;
use SpeedDelivery\Hub\LogisticsHub;
use SpeedDelivery\Merchandise\ManufactureProduct;
use SpeedDelivery\Merchandise\RawMaterial;
use SpeedDelivery\Observe\MaintenanceService;
use SpeedDelivery\Package\Package;

define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);
$autoload = DOCUMENT_ROOT . './vendor/autoload.php';
require $autoload;

$hub = LogisticsHub::getInstance();
$maintenance = new MaintenanceService();
$hub->attach($maintenance);

$factories = [
    'VAN-001' => new VanFactory(),
    'CBIKE-001' => new CargoBikeFactory(),
    'DRONE-001' => new DroneFactory()
];

$fleet = [];
foreach ($factories as $registration => $factory) {
    $fleet[$registration] = $factory->commissionVehicle($registration);
}
$hub->setStrongWindWeather(true);

$driver_L_001 = new DeliveryPerson('L-001', 'Beryl', [Authorization::Permis_B]);
$driver_L_002 = new DeliveryPerson('L-002', 'Corentin');
$driver_L_003 = new DeliveryPerson('L-003', 'Raphaël', [Authorization::Licence_drone]);

$merchandise_001 = new ManufactureProduct(
    'PROD-001',
    40.0,
    1.5,
    250.0,
    'BARCODE-12345',
    false,
    20.0,
);
$merchandise_002 = new RawMaterial(
    'RMAT-001',
    20.5,
    0.4,
    460.0,
    BulkType::Liquide,
    ''
);
$merchandise_003 = new ManufactureProduct(
    'PROD-002',
    5.0,
    0.5,
    25.0,
    'BARCODE-54321',
    true,
    20.0,
);

$package_001 = new Package('COLIS-001', $merchandise_001, false, PackageStatus::En_attente);
$package_002 = new Package('COLIS-002', $merchandise_002, true, PackageStatus::En_attente);
$package_003 = new Package('COLIS-003', $merchandise_003, false, PackageStatus::En_attente);

$hub->addPackageToDock($package_001);
$hub->addPackageToDock($package_002);
$hub->addPackageToDock($package_003);

foreach ($hub->controlReceptionDock() as $report) {
    echo $report . "\n";
}
$tournees = [
    [
        'vehicleId' => 'VAN-001',
        'driver' => $driver_L_001,
        'package' => $package_001,
        'distance' => 180.0,
    ],
    [
        'vehicleId' => 'DRONE-001',
        'driver' => $driver_L_003,
        'package' => $package_002,
        'distance' => 30.0,
    ],
    [
        'vehicleId' => 'CBIKE-001',
        'driver' => $driver_L_002,
        'package' => $package_003,
        'distance' => 10.0,
    ]
];

foreach ($tournees as $tournee) {
    $vehicle = $fleet[$tournee['vehicleId']];
    $package = $tournee['package'];

    try {
        $vehicle->assignDeliveryPerson($tournee['driver']);
        $vehicle->loadPackage($package);
        $vehicle->makeTrip($tournee['distance']);
        $hub->checkEnergy();
        echo "Tournée effectuée avec succès : {$package->getIdPackage()} livré.\n";
    } catch (LogisticsException $e) {
        echo "Tournée impossible ({$tournee['vehicleId']}) : {$e->getMessage()}\n";
        $hub->reportCriticalException($vehicle, $e);
    }
}

$maintenance->report();
