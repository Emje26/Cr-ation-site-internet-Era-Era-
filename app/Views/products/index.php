<?php
/** @var array $products */
/** @var array $categories */
/** @var int|null $activeCat */
?>
<h1>Boutique</h1>

<div class="shop-layout">
    <aside class="shop-sidebar">
        <h2>Catégories</h2>
        <ul class="filter-list">
            <li class="<?= $activeCat === null ? 'active' : '' ?>">
                <a href="<?= url('/produits') ?>">Tous les produits</a>
            </li>
            <?php foreach ($categories as $category): ?>
                <li class="<?= $activeCat === (int) $category['id'] ? 'active' : '' ?>">
                    <a href="<?= url('/produits?categorie=' . (int) $category['id']) ?>">
                        <?= e($category['name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <div class="shop-content">
        <?php if (empty($products)): ?>
            <p class="muted">Aucun produit dans cette catégorie pour l'instant.</p>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php include __DIR__ . '/_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
