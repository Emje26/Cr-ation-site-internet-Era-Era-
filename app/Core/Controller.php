<?php

namespace App\Core;

/**
 * Contrôleur de base. Fournit le rendu des vues et quelques aides HTTP.
 */
abstract class Controller
{
    /**
     * Rend une vue dans le layout principal.
     *
     * @param string $view  Chemin de la vue (ex: "products/index").
     * @param array  $data  Variables passées à la vue.
     */
    protected function view(string $view, array $data = []): void
    {
        $viewFile = dirname(__DIR__) . '/Views/' . $view . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("Vue introuvable : {$view}");
        }

        extract($data, EXTR_SKIP);

        // Capture le contenu de la vue pour l'injecter dans le layout.
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require dirname(__DIR__) . '/Views/layouts/main.php';
    }

    /** Réponse JSON (pratique pour une future API / front découplé). */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /** Redirige vers un chemin interne. */
    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}
