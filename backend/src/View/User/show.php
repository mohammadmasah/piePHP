<section class="profile-page">
    <h1>Profile</h1>

    <?php if (isset($message)) : ?>
        <p role="<?= $messageRole ?? "status" ?>">
            <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <dl>
        <dt>First Name</dt>
        <dd><?= htmlspecialchars($user["first_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>

        <dt>Last Name</dt>
        <dd><?= htmlspecialchars($user["last_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>

        <dt>Email</dt>
        <dd><?= htmlspecialchars($user["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>
    </dl>


    <h2>Modify Account</h2>

    <form action="<?= BASE_URI ?>/profile/update" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>">

        <label for="first_name">First Name</label>
        <input id="first_name" name="first_name" type="text" maxlength="20" value="<?= htmlspecialchars($user["first_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>

        <label for="last_name">Last Name</label>
        <input id="last_name" name="last_name" type="text" maxlength="20" value="<?= htmlspecialchars($user["last_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= htmlspecialchars($user["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>
        <label for="password">New Password</label>
        <input id="password" name="password" type="password" minlength="8" maxlength="30" autocomplete="new-password">
            <small>Leave empty to keep the current password</small>
        <button type="submit">Update account</button>
    </form>


    <h2>Delete Account</h2>

    <form action="<?= BASE_URI ?>/profile/delete" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>">
        <label>
            <input type="checkbox" name="confirm_delete" value="1" required>
            I confirm that I want to permanently delete my account
        </label>
        <button type="submit">Delete account</button>
    </form>

    <form action="<?= BASE_URI ?>/logout" method="post">
        <button type="submit">Log out</button>
    </form>
</section>
