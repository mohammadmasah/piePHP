# Base de données My Cinema

Nous exécutons ces commandes dans le client MySQL, depuis la racine du projet :

```sql
SOURCE backend/database/schema.sql;
SOURCE backend/database/seeds/my_cinema.sql;
```

Le schéma crée les tables absentes ; il ne met pas à jour la structure des tables déjà présentes.
Le jeu de démonstration ajoute trois genres, trois films fictifs, un compte et deux historiques.
Une nouvelle exécution ne duplique pas ces données et ne modifie pas les enregistrements existants.

Compte de démonstration local : `demo@piephp.test`, mot de passe `CinemaDemo2026!`.
Nous stockons son mot de passe sous forme de hash Argon2id. Ce compte est réservé à la démonstration locale.

## Relations et suppression

| Relation | Clé étrangère | Règle de suppression |
| --- | --- | --- |
| Film → Genre | `films.genre_id` | Un genre utilisé par un film ne peut pas être supprimé (`RESTRICT`). |
| User → Historiques | `historiques.user_id` | Supprimer un utilisateur supprime ses historiques (`CASCADE`). |
| Historique → Film | `historiques.film_id` | Supprimer un film supprime les historiques associés (`CASCADE`). |

Nous autorisons une seule entrée d'historique par couple utilisateur/film grâce à la contrainte unique `(user_id, film_id)`.
`watched_at` reçoit automatiquement la date de création si aucune date n'est fournie.

## Validation effectuée

Nous avons importé les données sur MySQL et répété l'import sans doublons.
Nous avons vérifié la lecture des quatre relations via Entity/ORM : Film → Genre,
Genre → Films, User → Historiques et Historique → Film.
Nous avons aussi vérifié sur MySQL la modification d'un film via `Entity::save()`,
le refus de supprimer un genre utilisé (`RESTRICT`) et la suppression des historiques
avec leur film ou leur utilisateur (`CASCADE`). Les tests utilisent des transactions
annulées par `ROLLBACK` ; le titre original du film est vérifié après annulation.
