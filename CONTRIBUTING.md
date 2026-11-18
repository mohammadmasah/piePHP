# Règles de contribution — PiePHP

## Style PHP : PSR-12

Nous appliquons PSR-12 pour conserver un style commun et faciliter nos revues de code.
Nous retenons les règles suivantes et nous nous référons à
[la norme officielle PSR-12](https://www.php-fig.org/psr/psr-12/).

- Nous utilisons 4 espaces par niveau d’indentation, sans tabulations.
- Nous plaçons les accolades ouvrantes des classes et des méthodes sur une nouvelle ligne.
- Pour une condition simple, nous plaçons l’accolade ouvrante sur la ligne du `if`.
- Nous déclarons explicitement la visibilité des propriétés et méthodes : `public`, `protected` ou `private`.
- Nous nommons les classes en PascalCase et les méthodes en camelCase.
- Nous utilisons les fins de ligne LF et supprimons les espaces en fin de ligne.
- Dans un fichier contenant uniquement du PHP, nous n’ajoutons pas la balise fermante `?>`.

Avant chaque intégration, nous faisons relire nos modifications par l’autre membre du binôme,
qui vérifie notamment le respect de ces règles.

## Conventions SQL

- Nous nommons les tables au pluriel et en minuscules, par exemple `users`.
- Nous nommons les colonnes en `snake_case`, par exemple `first_name` et `created_at`.
- Nous utilisons `id` comme clé primaire et `<entité>_id` pour les clés étrangères,
  par exemple `user_id`.
- Nous écrivons les mots-clés SQL en majuscules : `SELECT`, `INSERT`, `UPDATE`, `DELETE`.
- Nous utilisons des requêtes préparées PDO pour les valeurs provenant des utilisateurs.
- Nous versionnons le schéma dans `backend/database/schema.sql` et gardons nos
  identifiants locaux dans `backend/config.local.json`, ignoré par Git.

## Organisation Git du binôme

- Nous gardons `main` pour la version stable et `dev` pour intégrer notre travail.
- Avant chaque nouvelle tâche, nous mettons notre branche `dev` à jour puis créons
  une branche dédiée, par exemple `register` ou `feat/loginAction`.
- Nous faisons de petits commits cohérents et poussons chaque étape terminée sur
  sa branche pour rendre notre travail accessible à l’autre membre du binôme.
- Nous rédigeons des messages de commit courts en anglais, avec un préfixe adapté :
  `feat:`, `fix:`, `docs:`, `refactor:` ou `chore:`.
- Nous ouvrons une Pull Request de la branche de travail vers `dev`. L’autre membre
  relit les changements avant l’intégration ; nous résolvons les conflits en
  préservant le travail de chacun.
- Nous lions la branche ou la Pull Request à la carte Trello et cochons les
  sous-tâches après vérification.
