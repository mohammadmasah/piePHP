<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section>
        <h1>Mon historique</h1>
    
        <?php if ($message !== '') : ?>
            <p role="alert"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <?php elseif ($historiques === []) : ?>
            <p>Vous n’avez encore ajouté aucun film à votre historique.</p>
        <?php else : ?>
            <ul>
                <?php foreach ($historiques as $historique) : ?>
                    <li>
                        <a href="<?= htmlspecialchars(BASE_URI . '/films/show?id=' . (int) $historique['film_id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            <?= htmlspecialchars($historique['film']['title'] ?? 'Film indisponible', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </a>
                        — Vu le <?= htmlspecialchars($historique['watched_at'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        <form action="<?= htmlspecialchars(BASE_URI . '/historique/delete', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" method="post">
                            <input type="hidden" name="id" value="<?= (int) $historique['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            <button type="submit">Retirer de mon historique</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    
        <p><a href="<?= htmlspecialchars(BASE_URI . '/', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Voir les films</a></p>
    </section>
</body>
</html>
