<section class="profile-page">
    <h1>Profile</h1>

    <dl>
        <dt>First Name</dt>
        <dd><?= htmlspecialchars($user["first_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>

        <dt>Last Name</dt>
        <dd><?= htmlspecialchars($user["last_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>

        <dt>Email</dt>
        <dd><?= htmlspecialchars($user["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></dd>
    </dl>

    <form action="<?= BASE_URI ?>/logout" method="post">
        <button type="submit">Log out</button>
    </form>
</section>
