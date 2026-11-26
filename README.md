# PiePHP — Framework MVC & My Cinema

Nous développons un framework PHP maison et une application de gestion de films.
Nous utilisons notre propre routeur, ORM, système d’entités et moteur de templates.

- **Visiteur** : consulter les films et leurs détails, créer un compte.
- **Utilisateur connecté** : gérer les films et les genres, son profil et son historique.
- **Équipe** : [suivi Trello](https://trello.com/b/kmslRPuB/piephp-framework-mvc-my-cinema) · [règles de contribution](CONTRIBUTING.md).

## Fonctionnement

```mermaid
flowchart TD
    A["Navigateur"] --> B["backend/index.php + autoload"]
    B --> C["Core : résolution de la route"]
    C --> D["Controller : accès et validation"]
    D --> E["Model / Entity / ORM"]
    E <--> F[(MySQL)]
    E --> D
    D --> G["View + TemplateEngine + CSS"]
    G --> A
```

| Dossier | Contenu |
| --- | --- |
| `backend/Core/` | Classes communes du framework. |
| `backend/src/Controller/` | Traitement des demandes et contrôles d’accès. |
| `backend/src/Model/` | Données, persistance et relations. |
| `backend/src/View/` | Pages, formulaires et navigation. |
| `backend/webroot/` | Ressources publiques, dont les feuilles CSS. |
| `backend/database/` | Schéma SQL et données de démonstration. |
| `docs/` | Architecture, décisions et validations. |

## Installation locale

Les commandes suivantes s’exécutent depuis la **racine du projet**.
Nous utilisons PHP **8.5**, MySQL **8.4 ou supérieur**, Git, les extensions
`pdo_mysql` et `mbstring`, ainsi que le support PHP d’Argon2id.
Aucune installation Composer ou npm n’est nécessaire.

### 1. Récupérer le code

```bash
git clone git@github.com:EpitechWebAcademiePromo2027/W-WEB-300-PAR-3-1-piephp-2.git
cd W-WEB-300-PAR-3-1-piephp-2
git switch dev
```

Le dépôt est privé : un accès GitHub et une clé SSH configurée sont nécessaires.
Pour un clone existant, avec les modifications locales déjà enregistrées :

```bash
git switch dev
git pull --ff-only origin dev
```

### 2. Préparer PHP et MySQL

Sur macOS avec Homebrew déjà installé :

```bash
brew install php mysql
brew services start mysql
php -v
mysql --version
php -r 'foreach (["pdo_mysql", "mbstring"] as $e) { echo $e . ": " . (extension_loaded($e) ? "OK" : "MANQUANT") . PHP_EOL; } echo "Argon2id: " . (in_array("argon2id", password_algos(), true) ? "OK" : "MANQUANT") . PHP_EOL;'
```

PHP doit être en version 8.5 ou supérieure et les trois contrôles doivent indiquer `OK`.
Sur un autre système, installer ces mêmes prérequis avec son gestionnaire de paquets
et démarrer MySQL avant de poursuivre.

### 3. Créer la base et son utilisateur

```bash
mysql -u root -p
```

Saisir le mot de passe MySQL local. Si une installation neuve n’a pas encore de
mot de passe root, utiliser `mysql -u root`.
Dans l’invite `mysql>`, exécuter :

```sql
SOURCE backend/database/schema.sql;
CREATE USER 'piephp_user'@'127.0.0.1' IDENTIFIED BY 'VOTRE_MOT_DE_PASSE_LOCAL';
GRANT SELECT, INSERT, UPDATE, DELETE ON piephp.* TO 'piephp_user'@'127.0.0.1';
SOURCE backend/database/seeds/my_cinema.sql;
SHOW TABLES FROM piephp;
EXIT;
```

Remplacer `VOTRE_MOT_DE_PASSE_LOCAL` par son propre mot de passe conforme à la
politique MySQL. Si le compte existe déjà, conserver ses identifiants et ne pas
réexécuter `CREATE USER`. Le schéma crée les tables absentes ; il ne migre pas les
tables existantes. Le seed est réexécutable sans dupliquer ses données.

### 4. Configurer la connexion

Si `backend/config.local.json` n’existe pas encore :

```bash
cp backend/config.local.example.json backend/config.local.json
```

Renseigner ce fichier avec le même utilisateur et le même mot de passe :

```json
{
  "host": "127.0.0.1",
  "port": 3306,
  "database": "piephp",
  "username": "piephp_user",
  "password": "VOTRE_MOT_DE_PASSE_LOCAL"
}
```

Ce fichier est ignoré par Git et reste propre à chaque poste.
Vérifier les identifiants avant de lancer le site :

```bash
mysql -h 127.0.0.1 -P 3306 -u piephp_user -p piephp
```

Si la connexion réussit, saisir `EXIT;`.

### 5. Démarrer le site

```bash
php -S 127.0.0.1:8082 -t backend
```

Ouvrir **http://127.0.0.1:8082/** et garder ce terminal ouvert.
`Ctrl+C` arrête le serveur. Si le port est occupé, choisir par exemple `8083`
dans la commande et dans l’adresse du navigateur.

Cette méthode est réservée au développement local. Elle sert les pages et le CSS
sur le même port, sans Apache, PHP-FPM ni réglage `.htaccess` supplémentaire.
Le port `8080` peut rester utilisé par une installation Apache existante.

## Vérification rapide

- Accueil : les films de démonstration apparaissent ; cliquer sur un titre ouvre sa fiche.
- Compte local de démonstration : **`demo@piephp.test` / `CinemaDemo2026!`**.
- Après connexion : tester le profil, les genres et le bouton **Film vu**.
- Historique : retirer un film doit conserver celui-ci dans le catalogue.

Commande de lancement et chargement des pages/CSS vérifiés sur PHP 8.5.12 avec
MySQL local. Chaque poste doit aussi réussir le contrôle de connexion ci-dessus.

**Docker** : le Compose actuel référence encore `frontend/`, supprimé du dépôt.
Il doit être adapté avant utilisation ; suivre la méthode locale ci-dessus.

## Documentation

[Architecture](docs/ARCHITECTURE.md) · [Implémentation et validations](docs/IMPLEMENTATION.md) · [Base de données](backend/database/README.md)
