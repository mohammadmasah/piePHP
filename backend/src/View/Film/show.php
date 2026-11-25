<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section>
        <h1><?= htmlspecialchars($film->title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    
        <dl>
            <dt>Genre</dt>
            <dd><?= htmlspecialchars($film->genre['name'] ?? 'Non renseigné', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
    
            <dt>Réalisateur</dt>
            <dd><?= htmlspecialchars($film->director ?? 'Non renseigné', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
    
            <dt>Durée</dt>
            <dd><?= $film->duration === null ? 'Non renseignée' : (int) $film->duration . ' minutes' ?></dd>
    
            <dt>Année de sortie</dt>
            <dd><?= $film->release_year === null ? 'Non renseignée' : (int) $film->release_year ?></dd>
        </dl>
    
        <h2>Description</h2>
        <p><?= nl2br(htmlspecialchars($film->description ?? 'Aucune description disponible.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></p>
    
        <p><a href="<?= htmlspecialchars(BASE_URI . '/', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Retour aux films</a></p>
    </section>
</body>
</html>
