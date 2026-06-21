<?php
/** @var array $items */
/** @var float $total */
?>
<h1>Mon panier</h1>

<?php if (empty($items)): ?>
    <p class="muted">Votre panier est vide.</p>
    <a class="btn btn-primary" href="<?= url('/produits') ?>">Continuer mes achats</a>
<?php else: ?>
    <table class="cart-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <a href="<?= url('/produits/' . (int) $item['product']['id']) ?>">
                            <?= e($item['product']['name']) ?>
                        </a>
                    </td>
                    <td><?= price($item['product']['price']) ?></td>
                    <td><?= (int) $item['quantity'] ?></td>
                    <td><?= price($item['line_total']) ?></td>
                    <td>
                        <form method="post" action="<?= url('/panier/supprimer') ?>">
                            <input type="hidden" name="product_id" value="<?= (int) $item['product']['id'] ?>">
                            <button type="submit" class="btn-link">Retirer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right"><strong>Total</strong></td>
                <td colspan="2"><strong><?= price($total) ?></strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="cart-actions">
        <form method="post" action="<?= url('/panier/vider') ?>">
            <button type="submit" class="btn btn-ghost">Vider le panier</button>
        </form>
        <a class="btn btn-primary" href="<?= url('/produits') ?>">Continuer mes achats</a>
    </div>
<?php endif; ?>
