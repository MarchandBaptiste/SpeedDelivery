# Projet de Logistique & Traçabilité Avancée **Speed Delivery**

# UML

![UML](/UML/UML.png)

## Démarrage rapide

### Prérequis

- PHP >= 8.1
- Composer

### Installation

1. Cloner le dépôt :
   ```bash
   git clone https://github.com/MarchandBaptiste/Library.git
   cd SpeedDelivery
   composer install
   php index.php
   ```

# Arboraissance

```text
│   .gitignore
│   composer.json
│   index.php
│   README.md
│   [POO]SpeedDeliveryV2.pdf
│
├───src
│   ├───DeliveryPerson
│   │       DeliveryPerson.php
│   │
│   ├───Enum
│   │       AlertType.php
│   │       Authorization.php
│   │       BulkType.php
│   │       PackageStatus.php
│   │
│   ├───Exception
│   │       InsufficientEnergyException.php
│   │       LogisticsException.php
│   │       MissingAuthorizationException.php
│   │       VehicleOverloadException.php
│   │
│   ├───Factory
│   │       CargoBikeFactory.php
│   │       DroneFactory.php
│   │       VanFactory.php
│   │       VehicleFactory.php
│   │
│   ├───Hub
│   │       LogisticsHub.php
│   │
│   ├───Merchandise
│   │       ManufactureProduct.php
│   │       Merchandise.php
│   │       RawMaterial.php
│   │
│   ├───Observe
│   │       MaintenanceAlert.php
│   │       MaintenanceService.php
│   │       Observe.php
│   │
│   ├───Package
│   │       Package.php
│   │
│   └───Vehicle
│           CargoBike.php
│           DroneDelivery.php
│           Rechargeable.php
│           Thermal.php
│           Van.php
│           Vehicle.php
│
├───UML
│       UML.png
│       UML.xmi
│
└───vendor
    │   autoload.php
    │
    └───composer
            autoload_classmap.php
            autoload_namespaces.php
            autoload_psr4.php
            autoload_real.php
            autoload_static.php
            ClassLoader.php
            LICENSE
```
