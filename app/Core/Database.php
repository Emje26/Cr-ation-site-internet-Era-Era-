<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Singleton d'accès à la base de données via PDO.
 *
 * On reste volontairement proche d'un schéma MySQL « WordPress-friendly »
 * (tables préfixées, colonnes simples) pour faciliter une migration future
 * vers WooCommerce.
 */
class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function connection(): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $config = App::config('db');

        // SQLite est pratique pour le développement local (aucun serveur à lancer).
        // En production, on utilise MySQL/MariaDB (compatible WooCommerce).
        if ($config['driver'] === 'sqlite') {
            $dsn = 'sqlite:' . $config['database'];
            $username = null;
            $password = null;
        } else {
            $dsn = sprintf(
                '%s:host=%s;port=%s;dbname=%s;charset=%s',
                $config['driver'],
                $config['host'],
                $config['port'],
                $config['database'],
                $config['charset']
            );
            $username = $config['username'];
            $password = $config['password'];
        }

        try {
            self::$instance = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE                         => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE              => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES                => false,
            ]);
        } catch (PDOException $e) {
            throw new \RuntimeException(
                'Connexion à la base de données impossible : ' . $e->getMessage(),
                (int) $e->getCode()
            );
        }

        return self::$instance;
    }

    /**
     * Retourne le nom complet d'une table avec son préfixe.
     */
    public static function table(string $name): string
    {
        return App::config('db')['prefix'] . $name;
    }
}
