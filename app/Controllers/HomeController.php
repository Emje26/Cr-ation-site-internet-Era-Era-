<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(): void
    {
        $products   = new Product();
        $categories = new Category();

        $this->view('home/index', [
            'title'      => 'Accueil',
            'featured'   => $this->safe(fn () => $products->featured()),
            'categories' => $this->safe(fn () => $categories->all('name')),
        ]);
    }

    public function contact(): void
    {
        $this->view('home/contact', [
            'title'   => 'Contact',
            'success' => $_SESSION['flash_success'] ?? null,
        ]);
        unset($_SESSION['flash_success']);
    }

    public function sendContact(): void
    {
        // Validation minimale du formulaire de contact.
        $name    = trim($_POST['name'] ?? '');
        $email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || !$email || $message === '') {
            $_SESSION['flash_error'] = 'Merci de remplir correctement tous les champs.';
            $this->redirect('/contact');
            return;
        }

        // Ici on enverrait l'e-mail / on enregistrerait la demande.
        $_SESSION['flash_success'] = 'Votre message a bien été envoyé. Merci !';
        $this->redirect('/contact');
    }

    /**
     * Exécute une requête modèle en tolérant l'absence de base de données
     * (utile en démo avant configuration de MySQL).
     */
    private function safe(callable $callback): array
    {
        try {
            return $callback();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
