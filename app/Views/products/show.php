<?php
/** @var array $product */
?>
<nav class="breadcrumb">
    <a href="<?= url('/produits') ?>">&larr; Retour à la boutique</a>
</nav>

<div class="product-detail">
    <div class="product-detail-image">
        <?php if (!empty($product['image'])): ?>
            <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
        <?php else: ?>
            <span class="thumb-placeholder large"><?= e(mb_substr($product['name'], 0, 1)) ?></span>
        <?php endif; ?>
    </div>

    <div class="product-detail-info">
        <h1><?= e($product['name']) ?></h1>
        <p class="product-price large"><?= price($product['price']) ?></p>

        <?php if (!empty($product['sku'])): ?>
            <p class="muted">Réf. <?= e($product['sku']) ?></p>
        <?php endif; ?>

        <div class="product-description">
            <?= nl2br(e($product['description'] ?? '')) ?>
        </div>

        <form method="post" action="<?= url('/panier/ajouter') ?>" class="add-to-cart">
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <label>
                Quantité
                <input type="number" name="quantity" value="1" min="1" max="99">
            </label>
            <button type="submit" class="btn btn-primary">Ajouter au panier</button>
        </form>
    </div>
</div>
