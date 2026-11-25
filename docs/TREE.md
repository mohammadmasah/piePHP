# PiePHP File Guide

## Project Overview

PiePHP is a small PHP MVC framework and application. The reusable framework code is under `backend/Core/`; routes, controllers, models and views for the application are under `backend/src/`.

The normal request flow is:

1. Apache receives a URL and `backend/.htaccess` forward application routes to `backend/index.php`.
2. `Core` asks `Router`to find the matching controller and action.
3. The controller reads the request, calls models as needed and selects a view.
4. Models use `Entity` and `ORM` to access MySQL through PDO.
5. The view produces HTML for the browser.

## Project Root

- `.editorconfig` = Editor conventions shared by contributors.
- `.env.example` = Example environment variables for Docker. Fill in local passwords in `.env`, not in this example.
- `.gitattributes` = Git attributes such as consistent line-ending behavior.
- `gitignore` = Files Git should not track, including local configuration and environment files.
- `.gitkeep` = Empty placeholder used to keep an otherwise empty directory in Git.
- `.htaccess` = Root Apache rules; currently empty.
- `CONTRIBUTING.md` = PHP style, SQL naming and team Git/PR workflow.
- `README.md` = Project introduction, Trello link, documentation links and Docker startup command.
- `compose.yaml` = Defines Docker services for the frontend, PHP backend and MySQL database. It refers to a `frontend/` build directory, which is not present in the current workspace; verify this before relying on Docker Compose.

## Backend Entry and Configuration

- `backend/index.php` = Main PHP entry point. Defines `BASE_URI`, loads the autoloader, and starts the Core.
- `backend/.htaccess` = Rewrites application URLs to `index.php` while letting selected paths such as `webroot`, `index.php`, and `robots.txt` pass through.
- `backend/router.php` = Empty placeholder; it currently contains no routing behavior.
- `backend/robots.txt` = Asks compliant search crawlers not to index the backend path. It is not access control or a security barrier.
- `backend/.dockerignore` = Prevents local config, environment files, Git data, runtime cache/logs, and Docker build files from entering the backend image.
- `backend/config.json` = Configuration file present in the backend. Current login/registration code reads `config.local.json`; check whether this file is still used before changing it.
- `backend/config.local.example.json` = Example shape for local MySQL connection settings.
- `backend/config.local.json` = Private local database credentials. It is ignored by Git and should not be committed or shared.
- `backend/Dockerfile` = Builds the PHP/Apache backend image and installs required PHP extensions.
- `backend/var/cache/` = Runtime cache directory.
- `backend/var/log/` = Runtime log directory.

## Framework Core

- `backend/Core/autoload.php` = Registers PHP autoloading and maps `Controller\` and `Model\` classes to files under `src/`.
- `backend/Core/Core.php` = Loads routes, normalizes the request path, creates the matching controller, and calls its action.
- `backend/Core/Router.php` = Stores route definitions and retrieves the route for a URL path.
- `backend/Core/Controller.php` = Base controller. Creates a `Request` and renders a view inside the shared layout.
- `backend/Core/Request.php` = Provides helpers for reading POST and query-string values.
- `backend/Core/Database.php` = Creates a PDO connection to MySQL with exception mode, associative fetches, and native prepares.
- `backend/Core/Entity.php` = Base record class. Stores fields, can load a record by ID, restricts field access, reads model relation metadata, and saves writable fields.
- `backend/Core/ORM.php` = Generic database operations (`create`, `read`, `update`, `delete`, and `find`) plus direct and pivot-based relation loading.
- `backend/Core/TemplateEngine.php` = Empty placeholder; no template engine functionality is currently implemented.

## Routes, Controllers and Models

- `backend/src/routes.php` = Maps URL paths such as `/login` and `/profile` to controller/action pairs.
- `backend/src/Controller/AppController.php` = Handles the home route by rendering the App index view.
- `backend/src/Controller/UserController.php` = Handles registration, login, profile display, and logout.
- `backend/src/Controller/FilmController.php`= Empty placeholder; no Film controller actions are currently implemented.
- `backend/src/Controller/GenreController.php` = Empty placeholder; no Genre controller actions are currently implemented.
- `backend/src/Controller/HistoriqueController.php` = Empty placeholder; no Historique controller actions are currently implemented.
- `backend/src/Model/UserModel.php` = Reads and changes user data. It has authentication lookups, excludes password hashes from profile queries, and validates hashes before storing them.
- `backend/src/Model/ArticleModel.php` = Maps the `articles` table, allows title/content persistence, and declares its comments and tags relations.
- `backend/src/Model/CommentModel.php` = Maps the `comments` table and declares the relation to its parent Article.
- `backend/src/Model/TagModel.php` = Maps the `tags` table and declares the reverse relation to Articles.
- `backend/src/Model/FilmModel.php` = Entity placeholder for Film data.
- `backend/src/Model/GenreModel.php` = Entity placeholder for Genre data.
- `backend/src/Model/HistoriqueModel.php` = Entity placeholder for history data.

## Views

- `backend/src/View/index.php` = Shared HTML layout that wraps the selected view content.
- `backend/src/View/App/index.php` = Home-page content (`Hello Epitech`).
- `backend/src/View/Error/404.php` = Not-found page content. Its current heading has malformed closing-tag markup.
- `backend/src/View/User/login.php` = Login form and escaped login/success messages.
- `backend/src/View/User/register.php` = Registration form and escaped result messages.
- `backend/src/View/User/show.php` = Profile display and POST logout form.
- `backend/src/View/User/index.php` = User-related template; check whether it is currently routed before relying on it.
- `backend/src/View/Film/add.php` = Film creation form template.
- `backend/src/View/Film/index.php` = Film list template.
- `backend/src/View/Film/show.php` = Single-film detail template.
- `backend/src/View/Film/update.php` = Film update form template.
- `backend/src/View/Genre/add.php` = Genre creation form template.
- `backend/src/View/Genre/index.php` = Genre list template.
- `backend/src/View/Genre/update.php` = Genre update form template.
- `backend/src/View/Historique/index.php` = History list template.
- `backend/src/View/Flash/default.php` = Default flash-message template.
- `backend/src/View/Flash/success.php` = Success flash-message template.
- `backend/src/View/Flash/error.php` = Error flash-message template.

## Database

- `backend/database/schema.sql` = Creates the database tables, columns, keys, and constraints for users, articles, comments, tags, and `articles_tags`.
- `backend/database/README.md` = Database documentation entry point; currently empty.
- `backend/database/migrations/README.md` = Migration documentation entry point; currently empty.
- `backend/database/seeds/README.md` = Seed-data documentation entry point; currently empty.

The `comments.article_id` foreign key connects each Comment to one Article. The
`articles_tags` pivot table stores Article–Tag ID pairs for the many-to-many
relationship. Its composite primary key prevents a duplicate pair.

## Docker and Apache

- `backend/docker/apache.conf` = Docker Apache configuration. Disables directory listings and denies HTTP access to internal folders and configuration files.
- `backend/docker/config.php` = Builds the container's local database config from environment variables and restricts its file permissions.
- `backend/docker/entrypoint.sh` = Generates the container config before starting Apache.
- `backend/docker/mysql.Dockerfile` = Builds the MySQL image and copies in the initial schema.
- `docs/DOCKER.md` — Docker setup, service roles, environment variables, persistence, and commands.
- `docs/apache/README.md` = Instructions for configuring local Apache and PHP-FPM.
- `docs/apache/piephp-local.conf.example` = Example Apache aliases for frontend assets. It refers to a `frontend/` directory, which is absent from the current workspace.

## Documentation

- `docs/ARCHITECTURE.md` = Architecture documentation file; currently empty.
- `docs/TREE.md` = File-tree/documentation file; currently empty. This guide can be placed here.
- `docs/IMPLEMENTATION.md` = Registration workflow, validation, input handling, hashing, and test decisions.
- `docs/USER_MODEL.md` = UserModel CRUD contract and validation notes.
- `docs/DOCKER.md` = Docker setup and operational documentation.
- `docs/apache/README.md` = Local Apache configuration instructions.

## Tests and Scripts

- `tests/controller_rendering.php` = Regression test checking that separate controller instances do not emit duplicate rendered output.
- `tests/README.md` = Test documentation entry point; currently empty.
- `scripts/check-scaffold.php` = Empty placeholder; no scaffold-checking behavior is currently implemented.
- `scripts/sync-assets.php` = Empty placeholder; no asset-sync behavior is currently implemented.

## Static Assets and Placeholders

- `backend/webroot/assets/` = Static asset directory; currently contains only a `.gitkeep` placeholder.
- `backend/webroot/css/` = CSS directory; currently contains only a `.gitkeep` placeholder.
- `backend/webroot/js/` = JavaScript directory; currently contains only a `.gitkeep` placeholder.
- `.gitkeep` files throughout the repository — Preserve empty folders in Git; they do not execute or affect the application.
