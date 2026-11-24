# Implémentation — décisions et réalisation

## Parcours MVC

Nous affichons le formulaire avec `GET /register` et traitons son envoi avec
`POST /register`. Le routeur dirige la requête vers `UserController::registerAction`.

- **View** — `backend/src/View/User/register.php` affiche les champs prénom, nom,
  email et mot de passe, ainsi que les messages du Controller.
- **Request** — `backend/Core/Request.php` centralise la lecture des champs POST
  avec `getPost()`. Nous validons ensuite les valeurs dans le Controller.
- **Model** — `UserModel::save()` enregistre le compte dans la table `users`.
  Nous avons harmonisé ce nom avec la checklist Trello.

## Traitement et affichage des entrées

- `getPost()` et `getPostParams()` renvoient les valeurs POST sans les modifier. `getQueryParams()` renvoie les valeurs POST pour une requête POST ; pour les autres méthodes, il renvoie les valeurs GET. Les deux sources ne sont pas fusionnées automatiquement.
- `Request` restitue les valeurs GET et POST sans les modifier. Le Controller vérifie leur type et leur format avant de les utiliser.
- `trim()` est utilisé pour retirer les espaces autour des noms et des e-mails. Pour un mot de passe, il sert uniquement à détecter une valeur vide : la valeur originale n'est jamais remplacée par le résultat de `trim()`.
- `stripslashes()` n'est pas appliqué. PHP moderne n'ajoute pas automatiquement de barres obliques aux entrées ; en supprimer pourrait modifier une valeur légitime.
- `htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` est appliqué au moment d'afficher une valeur dans une page HTML, pas lors de la lecture de la requête ni avant son stockage.
- Les requêtes préparées séparent les valeurs utilisateur du SQL. Les mots de passe sont stockés sous forme de hash avec `password_hash()` et vérifiés avec `password_verify()`.

## Décisions importantes

- Nous conservons le JavaScript dans `frontend/js/register.js`, sans copie dans
  le backend. Apache sert les deux dossiers sur le même port local, `8080`.
- Les contrôles HTML et les indicateurs JavaScript guident la saisie ; nous
  vérifions aussi les données côté serveur, car le navigateur peut être contourné.
- Nous exigeons des valeurs textuelles non vides, des noms de 20 caractères
  maximum et un email valide. Le mot de passe contient de 8 à 30 caractères,
  avec au moins une majuscule, un chiffre et un caractère spécial.
- Nous stockons uniquement le hash du mot de passe, produit par
  `password_hash()` avec `PASSWORD_ARGON2ID`.
- Nous utilisons PDO et des requêtes préparées avec paramètres pour séparer les
  données du SQL. La contrainte `UNIQUE` sur l’email empêche les doublons.
- Nous gardons les identifiants de connexion dans `backend/config.local.json`,
  ignoré par Git. La base utilise InnoDB et `utf8mb4`.
- Nous affichons les messages dans le formulaire avec `htmlspecialchars()`.
  Une erreur technique produit un message générique, sans détail SQL.

## Résultats et validation

Nous avons vérifié la création d’un compte et sa présence dans la base, le hash
du mot de passe, le refus des champs invalides et le message d’email déjà utilisé.
Les réponses sont `201` en cas de création, `422` pour une saisie invalide,
`409` pour un doublon et `503` en cas d’indisponibilité technique.

Après une inscription réussie, nous proposons le lien **Se connecter** vers
`/login`. Nous avons vérifié sa destination ; le fonctionnement de la connexion
et des sessions relève de la carte Login, prise en charge par notre collègue.

Nous travaillons sur la branche `register`, avec de petits commits en anglais.
L’intégration se fait dans `dev` après validation.

Suivi : [carte Inscription](https://trello.com/c/tuMn7OVt) ·
[carte Login](https://trello.com/c/gv3AWyVE).

## My Cinema — schéma, entités et relations (carte 18)

- Nous avons ajouté `genres`, `films` et `historiques`, avec leurs clés étrangères.
  Les modèles utilisent Entity/ORM ; les trois contrôleurs disposent de leur squelette.
- Nous avons configuré les relations Film → Genre, Genre → Films,
  User → Historiques et Historique → Film.
- Nous empêchons la suppression d'un genre utilisé (`RESTRICT`). La suppression
  d'un utilisateur ou d'un film supprime les historiques associés (`CASCADE`).
- Nous limitons l'historique à une entrée par couple utilisateur/film avec une
  contrainte unique. C'est notre choix pour éviter les doublons de films vus.
- Nous avons ajouté un jeu de démonstration réexécutable : trois genres,
  trois films fictifs, un compte local et deux historiques.
- Nous avons vérifié sur MySQL les imports sans doublons et la lecture des quatre
  relations via Entity/ORM. Nous avons aussi validé la modification d'un film,
  le refus de supprimer un genre utilisé et les deux suppressions en cascade des
  historiques. Les modifications de test ont été annulées par `ROLLBACK`.

Les fonctionnalités des contrôleurs et les pages My Cinema restent à développer.
Les commandes d'import et les détails figurent dans le
[guide de la base de données](../backend/database/README.md).

Suivi : [carte 18](https://trello.com/c/OA1p5wxJ).
