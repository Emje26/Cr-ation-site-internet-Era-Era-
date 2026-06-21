<?php

declare(strict_types=1);

/**
 * Point d'entrée unique (front controller) du site Era Era.
 * Toutes les requêtes HTTP passent par ce fichier.
 */

use App\Core\App;

define('BASE_PATH', dirname(__DIR__));

// --- Autoloader PSR-4 minimal pour le namespace "App\" ---
spl_autoload_register(static function (string $class): void {
    $prefix  = 'App\\';
    $baseDir = BASE_PATH . '/app/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file     = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

// Fonctions utilitaires globales
require BASE_PATH . '/app/Core/helpers.php';

// Démarrage de la session (panier, messages flash...)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lancement de l'application
(new App())->run();
