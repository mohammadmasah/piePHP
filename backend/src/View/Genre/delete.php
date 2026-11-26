<section class="genres-page" lang="fr">
    <h1>Supprimer un genre</h1>

    <?php if ($message !== '') : ?>
        <p class="genre-message" role="alert"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php endif; ?>

    <p>Voulez-vous supprimer le genre « <?= htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> » ?</p>

    <form action="<?= htmlspecialchars(BASE_URI . '/genres/delete?id=' . (int) $id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <button class="genre-danger" type="submit">Confirmer la suppression</button>
    </form>

    <p><a href="<?= htmlspecialchars(BASE_URI . '/genres', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Annuler</a></p>
</section>
