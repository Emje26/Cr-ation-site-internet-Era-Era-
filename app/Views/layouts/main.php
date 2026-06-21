<?php
/** @var string $content  Contenu de la page injecté par le contrôleur. */
/** @var string $title    Titre de la page (optionnel). */
$appName  = \App\Core\App::config('app_name');
$pageName = isset($title) ? $title . ' — ' . $appName : $appName;
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageName) ?></title>
    <meta name="description" content="<?= e($appName) ?> — boutique en ligne.">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= url('/') ?>"><?= e($appName) ?></a>
        <nav class="main-nav">
            <a href="<?= url('/') ?>">Accueil</a>
            <a href="<?= url('/produits') ?>">Boutique</a>
            <a href="<?= url('/contact') ?>">Contact</a>
            <a class="cart-link" href="<?= url('/panier') ?>">
                Panier <span class="cart-badge"><?= (int) $cartCount ?></span>
            </a>
        </nav>
    </div>
</header>

<main class="container site-main">
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-error"><?= e($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> <?= e($appName) ?>. Tous droits réservés.</p>
        <p class="muted">Architecture MVC en PHP — compatible WooCommerce.</p>
    </div>
</footer>

<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
