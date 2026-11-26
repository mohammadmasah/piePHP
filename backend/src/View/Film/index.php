<section class="films-page" lang="fr">
    <h1>Les films</h1>

    <?php if (isset($_SESSION['user_id'])) : ?>
    <p><a href="<?= htmlspecialchars(BASE_URI . '/films/add', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Ajouter un film</a></p>
    <?php endif; ?>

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
                    <?php if (isset($_SESSION['user_id'])) : ?>
                    <a href="<?= htmlspecialchars(BASE_URI . '/films/update?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Modifier</a>
                    <a href="<?= htmlspecialchars(BASE_URI . '/films/delete?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Supprimer</a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
