<section class="profile-page" lang="fr">
    <h1>Mon profil</h1>

    <?php if (isset($message)) : ?>
        <p role="<?= htmlspecialchars($messageRole ?? "status", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>">
            <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <dl>
        <dt>Prénom</dt>
        <dd><?= htmlspecialchars($user["first_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>

        <dt>Nom</dt>
        <dd><?= htmlspecialchars($user["last_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>

        <dt>Adresse email</dt>
        <dd><?= htmlspecialchars($user["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>
    </dl>


    <details class="profile-panel" name="profile-action">
        <summary>Modifier mon profil</summary>

    <form action="<?= htmlspecialchars(BASE_URI . "/profile/update", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" method="post" class="profile-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>">

        <label for="first_name">Prénom</label>
        <input id="first_name" name="first_name" type="text" maxlength="20" autocomplete="given-name" value="<?= htmlspecialchars($user["first_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>

        <label for="last_name">Nom</label>
        <input id="last_name" name="last_name" type="text" maxlength="20" autocomplete="family-name" value="<?= htmlspecialchars($user["last_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>

        <label for="email">Adresse email</label>
        <input id="email" name="email" type="email" maxlength="255" autocomplete="email" value="<?= htmlspecialchars($user["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>
        <label for="password">Nouveau mot de passe</label>
        <input id="password" name="password" type="password" minlength="8" maxlength="30" autocomplete="new-password" aria-describedby="password-help">
            <small id="password-help">Laissez ce champ vide pour conserver votre mot de passe actuel.</small>
        <button type="submit">Enregistrer les modifications</button>
    </form>
    </details>


    <details class="profile-panel profile-delete-panel" name="profile-action">
        <summary>Supprimer mon compte</summary>
    <p>Cette action est définitive et supprime également votre historique.</p>

    <form action="<?= htmlspecialchars(BASE_URI . "/profile/delete", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" method="post" class="profile-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>">
        <label class="profile-confirm">
            <input type="checkbox" name="confirm_delete" value="1" required>
            Je confirme la suppression définitive de mon compte.
        </label>
        <button class="profile-danger" type="submit">Supprimer mon compte</button>
    </form>
    </details>

    <form action="<?= htmlspecialchars(BASE_URI . "/logout", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <button class="profile-secondary" type="submit">Se déconnecter</button>
    </form>
</section>
