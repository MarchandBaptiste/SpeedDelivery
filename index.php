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
$factories = [
    'VAN-001' => new VanFactory(),
    'CBIKE-001' => new CargoBikeFactory(),
    'DRONE-001' => new DroneFactory(),
];

$fleet = [];
foreach ($factories as $registration => $factory) {
    $fleet[$registration] = $factory->commissionVehicle($registration);
}

$driver_L_001 = new DeliveryPerson('L-001', 'Beryl', [Authorization::Permis_B]);
$driver_L_002 = new DeliveryPerson('L-002', 'Corentin');
$driver_L_003 = new DeliveryPerson('L_003', 'Raphaël', [Authorization::Licence_drone]);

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
$package_002 = new Package('COLIS-002', $merchandise_002, true, packageStatus::En_attente);
$package_003 = new Package('COLIS-003', $merchandise_003, false, packageStatus::En_attente);

$hub->addPackageToDock($package_001);
$hub->addPackageToDock($package_002);
$hub->addPackageToDock($package_003);

foreach ($hub->controlReceptionDock() as $report) {
    echo $report;
}
try {
    $fleet['VAN-001']->assignDeliveryPerson($driver_L_001);
    $fleet['VAN-001']->loadPackage($package_001);
    $fleet['VAN-001']->makeTrip(40.0);
    $fleet['DRONE-001']->assignDeliveryPerson($driver_L_002);
    $fleet['DRONE-001']->loadPackage($package_002);
    $fleet['DRONE-001']->makeTrip(30.0);
    $fleet['CBIKE-001']->assignDeliveryPerson($driver_L_003);
    $fleet['CBIKE-001']->loadPackage($package_003);
    $fleet['CBIKE-001']->makeTrip(10.0);

    echo "Tournée effectuée avec succès.{$package_001->getIdPackage()} livré.\n";
} catch (LogisticsException $e) {
    echo "Tournée impossible : {$e->getMessage()}\n";
}

$hub = LogisticsHub::getInstance();
$maintenance = new MaintenanceService();
$hub->attach($maintenance);

$van_001 = (new VanFactory())->commissionVehicle('VAN-001');

try {
    $van_001->makeTrip(180.0);
    echo "Livraison effectuée.\n";
} catch (LogisticsException $e) {
    $hub->reportCriticalException($van_001, $e);
}
$hub->checkEnergy();
$maintenance->report();
