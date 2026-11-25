<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section>
        <h1>Les films</h1>
    
        <?php if ($message !== '') : ?>
            <p role="alert"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <?php elseif ($films === []) : ?>
            <p>Aucun film disponible pour le moment.</p>
        <?php else : ?>
            <ul>
                <?php foreach ($films as $film) : ?>
                    <li>
                    <a href="<?= htmlspecialchars(BASE_URI . '/films/show?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <?= htmlspecialchars($film['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </a>
                        — <?= htmlspecialchars($film['genre']['name'] ?? 'Genre non renseigné', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</body>
</html>
