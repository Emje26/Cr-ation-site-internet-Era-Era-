// JS minimal du site Era Era.
// Mise à jour visuelle immédiate du badge panier après ajout (UX).
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[action$="/panier/ajouter"]').forEach(function (form) {
        form.addEventListener('submit', function () {
            var badge = document.querySelector('.cart-badge');
            if (!badge) return;
            var qtyInput = form.querySelector('input[name="quantity"]');
            var qty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
            badge.textContent = (parseInt(badge.textContent, 10) || 0) + qty;
        });
    });
});
