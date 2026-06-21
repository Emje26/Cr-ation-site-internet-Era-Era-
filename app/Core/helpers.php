<?php

use App\Core\App;

/**
 * Fonctions utilitaires globales pour les vues.
 */

if (!function_exists('e')) {
    /** Échappe une valeur pour un affichage HTML sûr. */
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /** Construit une URL absolue à partir de l'URL de l'application. */
    function url(string $path = ''): string
    {
        return rtrim(App::config('app_url'), '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /** URL d'un fichier statique (css, js, images). */
    function asset(string $path): string
    {
        return url($path);
    }
}

if (!function_exists('price')) {
    /** Formate un montant avec la devise configurée. */
    function price($amount): string
    {
        $symbol = App::config('currency_symbol');

        return number_format((float) $amount, 2, ',', ' ') . ' ' . $symbol;
    }
}

if (!function_exists('old')) {
    /** Récupère une valeur postée (repopulation de formulaire). */
    function old(string $key, $default = '')
    {
        return $_POST[$key] ?? $default;
    }
}
