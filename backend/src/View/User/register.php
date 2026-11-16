<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription — PiePHP</title>
</head>
<body>
    <h1>Créer un compte</h1>

    <form action="../../../index.php" method="post">
        <p>
            <label for="first_name">Prénom</label>
            <input id="first_name" name="first_name" type="text" autocomplete="given-name" required>
        </p>

        <p>
            <label for="last_name">Nom</label>
            <input id="last_name" name="last_name" type="text" autocomplete="family-name" required>
        </p>

        <p>
            <label for="email">Adresse email</label>
            <input id="email" name="email" type="email" autocomplete="email" required>
        </p>

        <p>
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
        </p>

        <button type="submit">Créer mon compte</button>
    </form>
</body>
</html>
