<section lang="fr">
    <h1>Gestion des genres</h1>
    <p><a href="<?= htmlspecialchars(BASE_URI . '/genres/add', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Ajouter un genre</a></p>

    <?php if ($message !== '') : ?>
        <p role="alert"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php elseif ($genres === []) : ?>
        <p>Aucun genre disponible.</p>
    <?php else : ?>
        <ul>
            <?php foreach ($genres as $genre) : ?>
                <li><?= htmlspecialchars($genre['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
