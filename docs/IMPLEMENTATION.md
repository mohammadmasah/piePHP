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

Le point 06 de la carte 18 est validé : le parcours Film → Genre fonctionne
dans les pages de la carte 21 ; l'ajout, la lecture et le retrait d'un historique
ont été vérifiés dans les pages de la carte 25.
Les commandes d'import et les détails figurent dans le
[guide de la base de données](../backend/database/README.md).

Suivi : [carte 18](https://trello.com/c/OA1p5wxJ).

## Gestion des genres (carte 20)

- Nous affichons la liste alphabétique sur `/genres`. Les routes `/genres/add`,
  `/genres/update?id=…` et `/genres/delete?id=…` permettent l'ajout, la modification
  et la confirmation de suppression. Les écritures utilisent POST.
- `GenreController` valide les entrées, `GenreModel` utilise Entity/ORM et les vues
  affichent les données avec `htmlspecialchars()`, sans requête SQL.
- Nous supprimons les espaces autour du nom et exigeons un texte UTF-8 de 1 à 100
  caractères. La contrainte unique refuse les doublons avec un message dans le formulaire.
- Le formulaire de modification affiche le nom actuel. Soumettre ce nom sans
  changement ne provoque pas d'erreur.
- La suppression nécessite une confirmation. Annuler conserve le genre ; un genre
  référencé par un film reste protégé par `RESTRICT`. Après suppression, nous
  redirigeons vers la liste avec une réponse `303`.
- Nous avons vérifié dans le navigateur l'ajout, le doublon, le préremplissage,
  la modification, le refus des noms composés uniquement d'espaces, l'annulation,
  la suppression d'un genre inutilisé et le refus de supprimer un genre utilisé.

Le point 06 est validé : renommer Comédie en Comédie test a actualisé le genre
affiché sur la fiche du film ; nous avons ensuite restauré le nom initial.
Le point 05 reste ouvert : la sélection des genres dans les formulaires Film
sera vérifiée dans les cartes 22 et 23. Les contrôles transversaux de sécurité
relèvent de la carte 26.

Suivi : [carte 20](https://trello.com/c/PY9P22dl).

## Films — accueil et fiche détaillée (carte 21)

- Nous avons relié `/` à `FilmController::indexAction()`. `FilmModel::findAll()`
  charge les films par titre alphabétique et leur genre via Entity/ORM.
- Chaque titre mène à `/films/show?id=…`. Le modèle charge le film par son id ;
  la fiche affiche titre, genre, réalisateur, durée, année et description.
  Les valeurs absentes ont un texte de remplacement et les textes sont échappés.
- Un id invalide ou un film absent produit une réponse HTTP `404`. Une panne
  de chargement produit `503` avec un message générique.
- Nous avons vérifié dans le navigateur les trois films de démonstration,
  les liens, une fiche complète et la mise à jour du nom du genre.
  Nous avons confirmé le statut `404` d'un film absent avec `curl -I`.
- Un test isolé de la vue avec une liste vide affiche
  « Aucun film disponible pour le moment. », sans modifier la base.

La checklist de développement est cochée ; la PR reste à faire relire avant intégration.
Les fonctionnalités d'ajout, de modification et de suppression des films relèvent
des cartes 22, 23 et 24 prises en charge par notre collègue.

Suivi : [carte 21](https://trello.com/c/rCkvahrX).

## Historique des films vus (carte 25)

- Nous affichons sur `/historique` uniquement les entrées du compte connecté,
  avec le titre du film chargé par la relation ORM, un lien vers sa fiche et la date.
  L'ajout utilise `Entity::save()` ; les vues ne contiennent aucune requête SQL.
- Le bouton **Film vu** envoie un POST vers `/historique/add`. Nous utilisons
  l'identifiant de session et vérifions que le film existe. La contrainte unique
  utilisateur/film refuse un second ajout avec le message « Ce film est déjà
  dans votre historique. » et une réponse `409`.
- Le bouton **Retirer de mon historique** envoie un POST vers `/historique/delete`.
  La suppression préparée dans le modèle exige l'id de l'entrée et celui du
  propriétaire dans la même requête ; elle ne supprime jamais le film.
- Les deux actions vérifient la session, la méthode POST et le jeton CSRF.
  Une session absente redirige vers la connexion ; une entrée absente ou
  appartenant à autrui produit `404`. Les erreurs techniques restent génériques.
- Nous avons confirmé dans le navigateur l'ajout, le refus d'un doublon,
  le retrait, la liste vide et la conservation du film dans le catalogue.
  Un test isolé sur SQLite en mémoire a confirmé la lecture limitée au propriétaire,
  le refus de supprimer l'entrée d'un autre compte et la conservation de son entrée.
  Ce dernier contrôle n'a pas modifié la base MySQL réelle.

Branche : `feat/watch-history`. Développement validé ; relecture de la PR
et intégration dans `dev` restent à effectuer.

Suivi : [carte 25](https://trello.com/c/qc8nK6a3).
