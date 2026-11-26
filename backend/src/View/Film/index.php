<section class="films-page" lang="fr">
    <h1>Les films</h1>

    <p><a href="<?= htmlspecialchars(BASE_URI . '/films/add', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Ajouter un film</a></p>

    <?php if (($message ?? '') !== '') : ?>
        <p role="alert"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php elseif ($films === []) : ?>
        <p>Aucun film disponible pour le moment.</p>
    <?php else : ?>
        <ul class="film-list">
            <?php foreach ($films as $film) : ?>
                <li>
                    <a href="<?= htmlspecialchars(BASE_URI . '/film?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <?= htmlspecialchars($film['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </a>
                    — <?= htmlspecialchars($film['genre']['name'] ?? 'Non renseigné', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    <a href="<?= htmlspecialchars(BASE_URI . '/films/update?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Modifier</a>
                    <a href="<?= htmlspecialchars(BASE_URI . '/films/delete?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Supprimer</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
