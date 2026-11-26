<section class="films-page" lang="fr">
    <h1><?= htmlspecialchars($film->title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>

    <dl>
        <dt>Genre</dt>
        <dd><?= htmlspecialchars($film->genre['name'] ?? 'Non renseigné', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>

        <dt>Réalisateur</dt>
        <dd><?= htmlspecialchars($film->director ?? 'Non renseigné', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>

        <dt>Durée</dt>
        <dd><?= $film->duration === null ? 'Non renseignée' : (int) $film->duration . ' minutes' ?></dd>

        <dt>Année de sortie</dt>
        <dd><?= $film->release_year === null ? 'Non renseignée' : (int) $film->release_year ?></dd>
    </dl>

    <h2>Description</h2>
    <p><?= nl2br(htmlspecialchars($film->description ?? 'Aucune description disponible.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></p>

    <?php if (isset($_SESSION['user_id'])) : ?>
        <form action="<?= htmlspecialchars(BASE_URI . '/historique/add', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" method="post">
            <input type="hidden" name="film_id" value="<?= (int) $film->id ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <button type="submit">Film vu</button>
        </form>
    <?php else : ?>
        <p><a href="<?= htmlspecialchars(BASE_URI . '/login', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Connectez-vous pour ajouter ce film à votre historique.</a></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])) : ?>
    <p>
        <a href="<?= htmlspecialchars(BASE_URI . '/films/update?id=' . (int) $film->id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Modifier le film</a>
        <a href="<?= htmlspecialchars(BASE_URI . '/films/delete?id=' . (int) $film->id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Supprimer le film</a>
    </p>
    <?php endif; ?>
    <p><a href="<?= htmlspecialchars(BASE_URI . '/', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Retour aux films</a></p>
</section>
