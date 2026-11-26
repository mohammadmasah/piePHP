<section>
    <h1>Delete Film</h1>

    <?php if ($film === null) : ?>
        <p>Film not found.</p>
    <?php elseif ($message !== '') : ?>
        <p role="alert"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php else : ?>
        <p>Delete <?= htmlspecialchars($film->title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>?</p>

        <form action="<?= htmlspecialchars(BASE_URI . '/films/delete?id=' . (int) $film->id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <label>
                <input type="checkbox" name="confirm_delete" value="1" required>
                I confirm that I want to permanently delete this film.
            </label>
            <button type="submit">Delete Film</button>
        </form>
    <?php endif; ?>

    <p><a href="<?= htmlspecialchars(BASE_URI . '/films', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Back to films</a></p>
</section>
