<?php
declare(strict_types=1);
session_start();

/**
 * AUTOLOADER CLASSI
 * Carica automaticamente DTO, VO, Entity, Mapper, Repo, DB
 */
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/../classes/';

    $paths = [
        $baseDir . $class . '.php',
        $baseDir . 'DTO/' . $class . '.php',
        $baseDir . 'VO/' . $class . '.php',
        $baseDir . 'Entity/' . $class . '.php',
        $baseDir . 'Mapper/' . $class . '.php',
        $baseDir . 'Repo/' . $class . '.php',
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

/**
 * CONNESSIONE PDO
 */
require_once __DIR__ . '/../classes/DB.php';
$pdo = getPDO();

/**
 * REPOSITORIES
 */
$repo = new UtenteRepo($pdo);

/**
 * Variabili globali utili
 */
$message = "";
