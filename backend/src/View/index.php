<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PiePHP</title>
    <?php if ($controllerName === 'Genre') : ?>
        <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/genres.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <?php endif; ?>
</head>
<body>
    <?= $viewContent ?>
</body>
</html>
