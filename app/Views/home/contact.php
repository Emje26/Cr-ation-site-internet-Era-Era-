<?php
/** @var string|null $success */
?>
<h1>Contact</h1>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<p>Une question ? Écrivez-nous, nous répondons rapidement.</p>

<form method="post" action="<?= url('/contact') ?>" class="form">
    <label>
        Nom
        <input type="text" name="name" value="<?= e(old('name')) ?>" required>
    </label>
    <label>
        E-mail
        <input type="email" name="email" value="<?= e(old('email')) ?>" required>
    </label>
    <label>
        Message
        <textarea name="message" rows="5" required><?= e(old('message')) ?></textarea>
    </label>
    <button type="submit" class="btn btn-primary">Envoyer</button>
</form>
