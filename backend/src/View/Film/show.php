<section>
    <?php if ($film === null) : ?>
        <h1>Film not found</h1>
        <p>The requested film does not exist.</p>
    <?php else : ?>
        <h1><?= htmlspecialchars($film['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>

        <?php if (!empty($film['description'])) : ?>
            <p><?= htmlspecialchars($film['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <?php endif; ?>

        <dl>
            <dt>Genre</dt>
            <dd><?= htmlspecialchars($film['genre']['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>

            <?php if (!empty($film['director'])) : ?>
                <dt>Director</dt>
                <dd><?= htmlspecialchars($film['director'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
            <?php endif; ?>

            <?php if (!empty($film['duration'])) : ?>
                <dt>Duration</dt>
                <dd><?= (int) $film['duration'] ?> minutes</dd>
            <?php endif; ?>

            <?php if (!empty($film['release_year'])) : ?>
                <dt>Release year</dt>
                <dd><?= (int) $film['release_year'] ?></dd>
            <?php endif; ?>
        </dl>

        <p>
            <a href="<?= htmlspecialchars(BASE_URI . '/films/update?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Modify</a>
            <a href="<?= htmlspecialchars(BASE_URI . '/films/delete?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Delete</a>
        </p>
    <?php endif; ?>

    <p><a href="<?= htmlspecialchars(BASE_URI . '/films', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Back to films</a></p>
</section>
