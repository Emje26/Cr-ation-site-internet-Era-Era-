<?php

namespace App\Models;

use App\Core\Model;

/**
 * Modèle Catégorie de produits (équivalent des "product_cat" WooCommerce).
 */
class Category extends Model
{
    protected string $table = 'categories';

    public function findBySlug(string $slug): ?array
    {
        $rows = $this->where('slug', $slug);

        return $rows[0] ?? null;
    }
}
