<?php

namespace App\Core;

/**
 * Routeur minimaliste : associe (méthode HTTP + URI) à un contrôleur/action.
 * Supporte les paramètres dynamiques de type {id}.
 */
class Router
{
    /** @var array<string, array<string, array{controller:string, action:string}>> */
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function get(string $uri, string $controller, string $action): void
    {
        $this->add('GET', $uri, $controller, $action);
    }

    public function post(string $uri, string $controller, string $action): void
    {
        $this->add('POST', $uri, $controller, $action);
    }

    private function add(string $method, string $uri, string $controller, string $action): void
    {
        $uri = '/' . trim($uri, '/');
        $this->routes[$method][$uri] = ['controller' => $controller, 'action' => $action];
    }

    /**
     * Résout la requête courante et exécute l'action correspondante.
     */
    public function dispatch(string $method, string $uri): void
    {
        $uri = '/' . trim(parse_url($uri, PHP_URL_PATH), '/');
        $method = strtoupper($method);

        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $pattern = $this->compile($route);

            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter(
                    $matches,
                    fn ($key) => !is_int($key),
                    ARRAY_FILTER_USE_KEY
                );

                $this->invoke($handler['controller'], $handler['action'], $params);
                return;
            }
        }

        $this->abort();
    }

    /** Transforme "/products/{id}" en expression régulière nommée. */
    private function compile(string $route): string
    {
        $pattern = preg_replace('#\{([a-zA-Z_]+)\}#', '(?P<$1>[^/]+)', $route);

        return '#^' . $pattern . '$#';
    }

    private function invoke(string $controller, string $action, array $params): void
    {
        $class = 'App\\Controllers\\' . $controller;

        if (!class_exists($class) || !method_exists($class, $action)) {
            $this->abort();
            return;
        }

        $instance = new $class();
        call_user_func_array([$instance, $action], $params);
    }

    private function abort(): void
    {
        http_response_code(404);
        $errorView = dirname(__DIR__) . '/Views/errors/404.php';
        if (is_file($errorView)) {
            require $errorView;
        } else {
            echo '404 — Page introuvable';
        }
        exit;
    }
}
