<?php

namespace App\Models;

use App\Core\Model;

/**
 * Modèle Produit.
 *
 * Le schéma (sku, name, price, stock_quantity...) reprend les notions
 * de WooCommerce pour faciliter une migration ultérieure.
 */
class Product extends Model
{
    protected string $table = 'products';

    /** Produits mis en avant sur la page d'accueil. */
    public function featured(int $limit = 6): array
    {
        $stmt = $this->db()->prepare(
            sprintf(
                'SELECT * FROM %s WHERE is_featured = 1 AND status = :status ORDER BY created_at DESC LIMIT %d',
                $this->table(),
                $limit
            )
        );
        $stmt->execute(['status' => 'publish']);

        return $stmt->fetchAll();
    }

    /** Produits publiés, éventuellement filtrés par catégorie. */
    public function published(?int $categoryId = null): array
    {
        if ($categoryId !== null) {
            $stmt = $this->db()->prepare(
                sprintf(
                    'SELECT * FROM %s WHERE status = :status AND category_id = :cat ORDER BY name ASC',
                    $this->table()
                )
            );
            $stmt->execute(['status' => 'publish', 'cat' => $categoryId]);

            return $stmt->fetchAll();
        }

        $stmt = $this->db()->prepare(
            sprintf('SELECT * FROM %s WHERE status = :status ORDER BY name ASC', $this->table())
        );
        $stmt->execute(['status' => 'publish']);

        return $stmt->fetchAll();
    }
}
