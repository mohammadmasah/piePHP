<section>
    <h1>Modify Film</h1>

    <?php if ($film === null) : ?>
        <p role="alert"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <a href="<?= htmlspecialchars(BASE_URI . '/films', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Back to films</a>
    <?php else : ?>
        <?php if ($message !== '') : ?>
            <p role="status"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="<?= htmlspecialchars(BASE_URI . '/films/update?id=' . (int) $id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <label for="title">Title</label>
            <input id="title" name="title" type="text" maxlength="255" value="<?= htmlspecialchars($values['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>

            <label for="genre_id">Genre</label>
            <select id="genre_id" name="genre_id" required>
                <?php foreach ($genres as $genre) : ?>
                    <option value="<?= (int) $genre['id'] ?>" <?= (string) $values['genre_id'] === (string) $genre['id'] ? 'selected' : '' ?>><?= htmlspecialchars($genre['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>

            <label for="description">Description</label>
            <textarea id="description" name="description"><?= htmlspecialchars($values['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>

            <label for="director">Director</label>
            <input id="director" name="director" type="text" maxlength="100" value="<?= htmlspecialchars($values['director'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

            <label for="duration">Duration (minutes)</label>
            <input id="duration" name="duration" type="number" min="1" max="32767" value="<?= htmlspecialchars($values['duration'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

            <label for="release_year">Release year</label>
            <input id="release_year" name="release_year" type="number" min="1888" max="2100" value="<?= htmlspecialchars($values['release_year'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

            <button type="submit">Save changes</button>
        </form>
    <?php endif; ?>
</section>
