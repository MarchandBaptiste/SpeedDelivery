# Arboraissance cible
```text
speed-delivery/
├── composer.json
├── .gitignore
├── README.md
├── bin/
│   └── main.php                  (ApplicationMain, version console)
├── public/
│   └── index.php                 (vide pour l'instant, futur point d'entrée web)
├── src/
│   ├── Enum/
│   │   ├── TypeVrac.php
│   │   ├── StatutColis.php
│   │   ├── Habilitation.php
│   │   └── TypeAlerte.php
│   ├── Exception/
│   │   ├── LogistiqueException.php
│   │   ├── SurchargeVehiculeException.php
│   │   ├── EnergieInsuffisanteException.php
│   │   └── HabilitationManquanteException.php
│   ├── Marchandise/
│   │   ├── Marchandise.php       (abstraite)
│   │   ├── MatierePremiere.php
│   │   └── ProduitManufacture.php
│   ├── Colis/
│   │   └── Colis.php
│   ├── Livreur/
│   │   └── Livreur.php
│   ├── Vehicule/
│   │   ├── Vehicule.php          (abstraite)
│   │   ├── Camionnette.php
│   │   ├── VeloCargo.php
│   │   ├── DroneLivraison.php
│   │   ├── Rechargeable.php      (interface)
│   │   └── Thermique.php         (interface)
│   ├── Fabrique/
│   │   ├── FabriqueVehicule.php  (abstraite)
│   │   ├── FabriqueCamionnette.php
│   │   ├── FabriqueVeloCargo.php
│   │   └── FabriqueDrone.php
│   ├── Hub/
│   │   └── HubLogistique.php     (singleton)
│   └── Observer/
│       ├── Observateur.php       (interface)
│       ├── AlerteMaintenance.php
│       └── ServiceMaintenance.php
└── tests/
    └── (PHPUnit plus tard)
```

# UML
![UML](/UML/UML.png)

## Changer UML a la fin car des changement de type de retour sont fait au fure et a mesure du dev

## Démarrage rapide

### Prérequis
* PHP >= 8.1
* Composer

### Installation

1. Cloner le dépôt :
   ```bash
   git clone https://github.com/MarchandBaptiste/Library.git
   cd SpeedDelivery
   composer install
   php index.php
   ```