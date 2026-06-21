<?php
/** @var array $featured */
/** @var array $categories */
?>
<section class="hero">
    <div class="hero-content">
        <h1>Bienvenue chez <?= e(\App\Core\App::config('app_name')) ?></h1>
        <p>Découvrez notre sélection de produits. Une boutique en ligne moderne, simple et rapide.</p>
        <a class="btn btn-primary" href="<?= url('/produits') ?>">Voir la boutique</a>
    </div>
</section>

<?php if (!empty($categories)): ?>
<section class="categories">
    <h2>Nos catégories</h2>
    <div class="chips">
        <?php foreach ($categories as $category): ?>
            <a class="chip" href="<?= url('/produits?categorie=' . (int) $category['id']) ?>">
                <?= e($category['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="featured">
    <h2>Produits en vedette</h2>
    <?php if (empty($featured)): ?>
        <p class="muted">
            Aucun produit pour le moment. Importez le schéma de base de données
            (<code>database/schema.sql</code>) puis les données de démonstration
            (<code>database/seed.sql</code>) pour afficher des produits.
        </p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($featured as $product): ?>
                <?php include dirname(__DIR__) . '/products/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
