<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section lang="fr">
        <h1>Ajouter un genre</h1>

        <?php if ($message !== '') : ?>
            <p role="status"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <?php endif; ?>
    
        <form action="<?= htmlspecialchars(BASE_URI . '/genres/add', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" method="post">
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
    </section>
</body>
</html>
