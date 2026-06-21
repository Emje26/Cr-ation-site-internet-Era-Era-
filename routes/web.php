<?php

use App\Core\Router;

/**
 * Définition des routes du site Era Era.
 * Retourne une closure qui enregistre les routes sur le routeur.
 */

return function (Router $router): void {
    // Accueil / vitrine
    $router->get('/', 'HomeController', 'index');
    $router->get('/contact', 'HomeController', 'contact');
    $router->post('/contact', 'HomeController', 'sendContact');

    // Catalogue produits
    $router->get('/produits', 'ProductController', 'index');
    $router->get('/produits/{id}', 'ProductController', 'show');

    // Panier
    $router->get('/panier', 'CartController', 'index');
    $router->post('/panier/ajouter', 'CartController', 'add');
    $router->post('/panier/supprimer', 'CartController', 'remove');
    $router->post('/panier/vider', 'CartController', 'clear');
};
