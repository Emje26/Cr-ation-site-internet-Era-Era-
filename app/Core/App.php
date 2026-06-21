<?php

namespace App\Core;

/**
 * Noyau de l'application : charge la configuration, l'autoloader,
 * les routes, puis dispatche la requête.
 */
class App
{
    private static array $config = [];
    private Router $router;

    public function __construct()
    {
        self::$config = require dirname(__DIR__, 2) . '/config/config.php';

        $this->configureErrors();

        $this->router = new Router();
        $registerRoutes = require dirname(__DIR__, 2) . '/routes/web.php';
        $registerRoutes($this->router);
    }

    /**
     * Accès à la configuration. `App::config('app_name')` ou `App::config('db')`.
     *
     * @return mixed
     */
    public static function config(string $key = null)
    {
        if ($key === null) {
            return self::$config;
        }

        return self::$config[$key] ?? null;
    }

    public function run(): void
    {
        $this->router->dispatch(
            $_SERVER['REQUEST_METHOD'] ?? 'GET',
            $_SERVER['REQUEST_URI'] ?? '/'
        );
    }

    private function configureErrors(): void
    {
        if (self::$config['debug'] ?? false) {
            ini_set('display_errors', '1');
            error_reporting(E_ALL);
        } else {
            ini_set('display_errors', '0');
            ini_set('log_errors', '1');
            ini_set('error_log', dirname(__DIR__, 2) . '/storage/logs/app.log');
        }
    }
}
