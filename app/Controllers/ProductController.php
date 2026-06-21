<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(): void
    {
        $products   = new Product();
        $categories = new Category();

        $categoryId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;

        // Si la base est indisponible, on affiche des listes vides plutôt que de planter.
        try {
            $list    = $products->published($categoryId);
            $catList = $categories->all('name');
        } catch (\Throwable $e) {
            $list    = [];
            $catList = [];
        }

        $this->view('products/index', [
            'title'      => 'Boutique',
            'products'   => $list,
            'categories' => $catList,
            'activeCat'  => $categoryId,
        ]);
    }

    public function show(string $id): void
    {
        $products = new Product();

        try {
            $product = $products->find((int) $id);
        } catch (\Throwable $e) {
            $product = null;
        }

        if ($product === null || ($product['status'] ?? '') !== 'publish') {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Produit introuvable']);
            return;
        }

        $this->view('products/show', [
            'title'   => $product['name'],
            'product' => $product,
        ]);
    }
}
