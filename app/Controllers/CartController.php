<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

/**
 * Gestion du panier via la session.
 * Le panier est un tableau : [product_id => quantity].
 */
class CartController extends Controller
{
    public function index(): void
    {
        $cart     = $_SESSION['cart'] ?? [];
        $products = new Product();

        $items = [];
        $total = 0.0;

        foreach ($cart as $productId => $quantity) {
            try {
                $product = $products->find((int) $productId);
            } catch (\Throwable $e) {
                $product = null;
            }
            if ($product === null) {
                continue;
            }

            $lineTotal = (float) $product['price'] * $quantity;
            $total    += $lineTotal;

            $items[] = [
                'product'    => $product,
                'quantity'   => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        $this->view('cart/index', [
            'title' => 'Mon panier',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity  = max(1, (int) ($_POST['quantity'] ?? 1));

        if ($productId > 0) {
            $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;
        }

        $this->redirect('/panier');
    }

    public function remove(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        unset($_SESSION['cart'][$productId]);

        $this->redirect('/panier');
    }

    public function clear(): void
    {
        $_SESSION['cart'] = [];
        $this->redirect('/panier');
    }
}
