<section class="genres-page" lang="fr">
    <h1>Ajouter un genre</h1>

    <?php if ($message !== '') : ?>
        <p class="genre-message" role="status"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="<?= htmlspecialchars(BASE_URI . '/genres/add', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <label for="genre-name">Nom du genre</label>
        <input
            id="genre-name"
            name="name"
            value="<?= htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
            type="text"
            maxlength="100"
            aria-describedby="genre-name-help"
            required
        >
        <p id="genre-name-help">Saisissez un nom de genre de 100 caractères maximum.</p>

        <button type="submit">Ajouter le genre</button>
    </form>
    <p><a href="<?= htmlspecialchars(BASE_URI . '/genres', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Retour aux genres</a></p>
</section>
