<?php

declare(strict_types=1);
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);
$autoload = DOCUMENT_ROOT . './vendor/autoload.php';

if (!file_exists($autoload)) {
    fwrite(STDERR, "Autoload introuvable. Lancez d'abord : composer install\n");
    exit(1);
}

require $autoload;
