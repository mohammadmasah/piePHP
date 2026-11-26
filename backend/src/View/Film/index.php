<section>
    <h1>Films</h1>

    <p><a href="<?= htmlspecialchars(BASE_URI . '/films/add', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Add Film</a></p>

    <?php if ($films === []) : ?>
        <p>No films available.</p>
    <?php else : ?>
        <ul>
            <?php foreach ($films as $film) : ?>
                <li>
                    <a href="<?= htmlspecialchars(BASE_URI . '/film?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <?= htmlspecialchars($film['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </a>
                    <a href="<?= htmlspecialchars(BASE_URI . '/films/update?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Modify</a>
                    <a href="<?= htmlspecialchars(BASE_URI . '/films/delete?id=' . (int) $film['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Delete</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
