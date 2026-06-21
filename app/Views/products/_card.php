<?php
/**
 * Carte produit réutilisable.
 * @var array $product  Doit être défini dans la portée appelante.
 */
?>
<article class="product-card">
    <a class="product-thumb" href="<?= url('/produits/' . (int) $product['id']) ?>">
        <?php if (!empty($product['image'])): ?>
            <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
        <?php else: ?>
            <span class="thumb-placeholder"><?= e(mb_substr($product['name'], 0, 1)) ?></span>
        <?php endif; ?>
    </a>
    <div class="product-body">
        <h3 class="product-name">
            <a href="<?= url('/produits/' . (int) $product['id']) ?>"><?= e($product['name']) ?></a>
        </h3>
        <p class="product-price"><?= price($product['price']) ?></p>
        <form method="post" action="<?= url('/panier/ajouter') ?>">
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="btn btn-small">Ajouter au panier</button>
        </form>
    </div>
</article>
