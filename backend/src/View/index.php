<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PiePHP</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/navbar.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <?php if ($controllerName === 'Genre') : ?>
        <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/genres.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <?php elseif ($controllerName === 'Film') : ?>
        <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/films.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <?php elseif ($controllerName === 'Historique') : ?>
        <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/history.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <?php endif; ?>
    <?php if ($controllerName === 'User' && $viewName === 'login') : ?>
        <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/login.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <?php elseif ($controllerName === 'User' && $viewName === 'show') : ?>
        <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/profile.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <?php endif; ?>
</head>
<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <?= $viewContent ?>
</body>
</html>
