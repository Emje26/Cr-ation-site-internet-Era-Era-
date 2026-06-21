<?php
/**
 * Configuration de l'application Era Era.
 *
 * Les valeurs peuvent être surchargées via des variables d'environnement,
 * ce qui facilite le déploiement (et une éventuelle migration WordPress/WooCommerce
 * qui s'appuie elle aussi sur une base MySQL).
 */

return [
    // Nom et URL publique du site
    'app_name'  => getenv('APP_NAME') ?: 'Era Era',
    'app_url'   => getenv('APP_URL')  ?: 'http://localhost:8000',
    'app_env'   => getenv('APP_ENV')  ?: 'local', // local | production
    'debug'     => filter_var(getenv('APP_DEBUG') ?: 'true', FILTER_VALIDATE_BOOLEAN),

    // Devise de la boutique
    'currency'        => getenv('APP_CURRENCY') ?: 'EUR',
    'currency_symbol' => getenv('APP_CURRENCY_SYMBOL') ?: '€',

    // Connexion base de données (compatible WordPress/WooCommerce : MySQL/MariaDB)
    'db' => [
        'driver'   => getenv('DB_DRIVER')   ?: 'mysql',
        'host'     => getenv('DB_HOST')     ?: '127.0.0.1',
        'port'     => getenv('DB_PORT')     ?: '3306',
        'database' => getenv('DB_NAME')     ?: 'eraera',
        'username' => getenv('DB_USER')     ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset'  => 'utf8mb4',
        // Préfixe des tables. WooCommerce utilise par défaut "wp_".
        'prefix'   => getenv('DB_PREFIX')   ?: 'ee_',
    ],
];
