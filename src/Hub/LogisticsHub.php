<?php

declare(strict_types=1);
class LogisticsHub {
    private static ?self $instance = null; // L'attribut qui stockera l'instance unique
    function __construct(
        private array $fleet = [],
        private array $receptionDock = [],
        private bool $strongWindWeather,
        private array $observes = [],
    )
    {}

    /**
    * La méthode statique qui permet d'instancier ou de récupérer l'instance unique
    **/
    public static function getInstance(): LogisticsHub
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

}