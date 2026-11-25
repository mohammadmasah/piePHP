<section class="genres-page" lang="fr">
    <h1>Gestion des genres</h1>
    <p><a href="<?= htmlspecialchars(BASE_URI . '/genres/add', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" class="genre-button">Ajouter un genre</a></p>

    <?php if ($message !== '') : ?>
        <p class="genre-message" role="alert"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php elseif ($genres === []) : ?>
        <p>Aucun genre disponible.</p>
    <?php else : ?>
        <ul class="genre-list">
            <?php foreach ($genres as $genre) : ?>
                <li>
                    <?= htmlspecialchars($genre['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    <a href="<?= htmlspecialchars(BASE_URI . '/genres/update?id=' . (int) $genre['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Modifier</a>
                    <a href="<?= htmlspecialchars(BASE_URI . '/genres/delete?id=' . (int) $genre['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" class="genre-delete-link">Supprimer</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
