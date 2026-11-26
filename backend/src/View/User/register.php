<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription — PiePHP</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/navbar.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URI . '/webroot/css/register.css', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <script src="<?= dirname(BASE_URI) ?>/frontend/js/register.js" defer></script>
</head>
<body>
    <?php require dirname(__DIR__) . '/partials/navbar.php'; ?>
    <main class="register-page">
    <h1>Créer un compte</h1>

    <?php if (isset($message)) : ?>
        <p role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($registrationSucceeded ?? false) : ?>
        <p><a href="<?= BASE_URI ?>/login">Se connecter</a></p>
    <?php endif; ?>

    <form action="<?= BASE_URI ?>/register" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <p>
            <label for="first_name">Prénom</label>
            <input id="first_name" name="first_name" type="text" autocomplete="given-name" maxlength="20" pattern="[\p{L}\p{M}]+([ '\u2019\u200C\-][\p{L}\p{M}]+)*" aria-describedby="name-rules" title="20 caractères maximum" required>
        </p>

        <p>
            <label for="last_name">Nom</label>
            <input id="last_name" name="last_name" type="text" autocomplete="family-name" maxlength="20" pattern="[\p{L}\p{M}]+([ '\u2019\u200C\-][\p{L}\p{M}]+)*" aria-describedby="name-rules" title="20 caractères maximum" required>
        </p>

        <p>
            <label for="email">Adresse email</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="30" autocapitalize="none" spellcheck="false" required>
        </p>

        <p>
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="30" pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^\p{L}\p{N}\s]).{8,30}" aria-describedby="password-rules" title="8 à 30 caractères, avec une majuscule, un chiffre et un caractère spécial." required>
        </p>

        <ul id="password-rules" aria-live="polite">
            <li id="password-length">○ Entre 8 et 30 caractères</li>
            <li id="password-uppercase">○ Au moins une majuscule (A–Z)</li>
            <li id="password-number">○ Au moins un chiffre (0–9)</li>
            <li id="password-special">○ Au moins un caractère spécial (ex. !, @, #)</li>
        </ul>

        <button type="submit">Créer mon compte</button>
    </form>
    </main>
</body>
</html>
