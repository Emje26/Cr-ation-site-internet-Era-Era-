<?php
/**
 * Cette vue peut être rendue seule (depuis le routeur) ou via le layout.
 * On gère donc les deux cas proprement.
 */
$standalone = !isset($content);
if ($standalone): ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>404 — Page introuvable</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<main class="container site-main">
<?php endif; ?>

    <section class="error-page">
        <h1>404</h1>
        <p>La page que vous cherchez n'existe pas ou a été déplacée.</p>
        <a class="btn btn-primary" href="/">Retour à l'accueil</a>
    </section>

<?php if ($standalone): ?>
</main>
</body>
</html>
<?php endif; ?>
