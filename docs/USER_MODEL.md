# UserModel — contrat du CRUD

Nous injectons une connexion PDO dans le constructeur du modèle.

| Méthode | Résultat |
| --- | --- |
| `save(prénom, nom, email, hash)` | Identifiant entier du compte créé. |
| `findById(id)` | Tableau `id`, `first_name`, `last_name`, `email`, ou `null`. Remplit le rôle de lecture par id. |
| `findByEmail(email)` | Tableau `id`, `email`, `password` (hash), ou `null` ; réservé à l'authentification. |
| `read_all()` | Liste de tableaux sans mot de passe, triée par id ; `[]` si vide. |
| `update(id, prénom, nom, email, hash = null)` | `true` si PDO signale une ligne modifiée, sinon `false`. Un hash `null` conserve le mot de passe. |
| `delete(id)` | `true` si une ligne est supprimée, sinon `false`. |

Nous transmettons uniquement des hashes à `save()` et `update()`. Sous MySQL,
une mise à jour avec des valeurs identiques peut retourner `false`, comme un id
absent : ce booléen ne constitue donc pas une preuve d'existence du compte.

Une violation de l'unicité de l'email lève une `PDOException` ; le Controller
doit produire le message utilisateur approprié. L'identité issue de la session,
les autorisations, la validation et la confirmation de suppression relèvent du
Controller et du parcours Profil. Le modèle ne donne pas de droit d'accès.

## Vérifications du 19 novembre 2026

Nous avons testé le CRUD sur une base SQLite temporaire en mémoire : id retourné,
lecture sans hash, ordre de la liste, table vide, id absent, doublons à la création
et à la modification, conservation ou remplacement du hash et suppression ciblée.
Les données réelles n'ont pas été modifiées. Ces vérifications ne remplacent pas
la validation finale de ces méthodes sur MySQL et dans le parcours Profil.
