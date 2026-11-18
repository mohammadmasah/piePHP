# Exécution locale avec Docker

Nous utilisons deux images applicatives distinctes et une base MySQL isolée :

| Service | Image | Rôle |
| --- | --- | --- |
| frontend | `piephp-frontend:local` | Nginx sert les ressources et transmet les pages PHP au backend. |
| backend | `piephp-backend:local` | PHP 8.5 et Apache exécutent le MVC, avec `mbstring` et `pdo_mysql`. |
| database | `piephp-database:local` | Image officielle MySQL 8.4 LTS, avec notre schéma, et volume persistant. |

Le navigateur accède à **http://localhost:8081**. Les ressources `/frontend/` et
les pages `/`, `/register`, `/user/add`, `/login` utilisent ce même port.
Nous gardons le port 8080 pour l'installation Apache Homebrew existante.

## Premier lancement sur chaque poste

Nous démarrons notre moteur Docker (Docker Desktop ou OrbStack), puis, à la racine :

```bash
cp .env.example .env
```

Nous renseignons dans `.env` deux mots de passe locaux distincts et non vides pour
`MYSQL_ROOT_PASSWORD` et `MYSQL_PASSWORD`. Nous ne versionnons jamais ce fichier.
Sur le poste préparé avec cette configuration, `.env` contient déjà des valeurs
générées automatiquement : nous ne le remplaçons pas par l'exemple vide.

```bash
docker compose up -d --build --wait
```

Compose construit les images frontend/backend et l'image MySQL contenant le schéma,
puis attend que la base et le backend soient prêts.
Nous n'avons pas besoin de configurer Apache, PHP ou MySQL directement sur le poste.

## Configuration et données

- Le backend utilise le nom de service `database`, et non `127.0.0.1`, pour MySQL.
- Son `config.local.json` est généré au démarrage dans le conteneur. La configuration
  Homebrew du poste n'est ni copiée dans l'image ni modifiée.
- Le schéma `backend/database/schema.sql` est importé lors de la première
  initialisation d'un volume vide. Nous le copions dans l'image MySQL pour éviter
  une dépendance au partage de dossiers macOS. Modifier ce fichier ne modifie pas
  une base déjà créée.
- Le volume `mysql_data` conserve les données après `docker compose down`.
- La base Docker est séparée de la base MySQL Homebrew : les comptes existants
  du poste ne sont pas importés automatiquement.
- Les ports de MySQL et du backend ne sont pas publiés sur le poste.
- Les sources sont copiées dans les images. Après un changement de code, nous
  relançons `docker compose up -d --build --wait` pour reconstruire et actualiser.
- Les mots de passe MySQL initialisent un nouveau volume. Pour une base existante,
  une modification de `.env` seule ne change pas les comptes : nous devons aussi
  modifier le mot de passe dans MySQL de manière coordonnée.

## Commandes utiles

```bash
docker compose ps
docker compose logs --tail=50
docker compose down
```

Pour consulter la base, nous utilisons le client présent dans son conteneur :

```bash
docker compose exec database mysql -u piephp_user -p piephp
```

Nous saisissons le mot de passe `MYSQL_PASSWORD` de notre `.env` à l'invite.
Nous n'utilisons pas `docker compose down -v` pour un arrêt normal : l'option `-v`
supprime le volume et ses données.

## Validation du 18 novembre 2026

Nous avons vérifié les trois services en état `healthy`, les pages et les ressources
statiques, une inscription avec réponse 201, le hash enregistré, le doublon avec
réponse 409 et les champs vides avec réponse 422. Le compte créé pour ce contrôle
a été supprimé. Nous avons aussi confirmé l'import automatique de `users` sur un
volume de test neuf. Les fichiers de configuration privés sont inaccessibles par HTTP
et les secrets du poste sont exclus de l'image backend.

Références : [ordre de démarrage Compose](https://docs.docker.com/compose/how-tos/startup-order/),
[guide PHP de Docker](https://docs.docker.com/guides/php/),
[image officielle MySQL](https://hub.docker.com/_/mysql).
