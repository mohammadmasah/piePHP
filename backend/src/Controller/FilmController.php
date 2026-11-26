<?php

namespace Controller;

use Core\Controller;
use Core\Database;
use Model\FilmModel;
use Model\GenreModel;

class FilmController extends Controller
{
    /** List films alphabetically. */
    public function indexAction(): void
    {
        try {
            $films = $this->database()->query(
                "SELECT id, title, genre_id, director, duration, release_year
                 FROM films
                 ORDER BY title ASC"
            )->fetchAll();
        } catch (\Throwable $error) {
            http_response_code(503);
            echo "Films are temporarily unavailable.";
            return;
        }

        $this->render("index", ["films" => $films]);
    }
  
    public function showAction(): void
    {
        $id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1],
        ]);

        if ($id === false) {
            http_response_code(404);
            $this->render("show", ["film" => null]);
            return;
        }

        try {
            $configFile = dirname(__DIR__, 2) . '/config.local.json';
            if (!is_readable($configFile)) {
                throw new \RuntimeException('Local configuration unavailable.');
            }
            $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
            $film = new FilmModel(Database::connect($config), ['id' => $id]);
        } catch (\Throwable $error) {
            if ($error instanceof \RuntimeException
                && $error->getMessage() === 'Enregistrement introuvable.') {
                http_response_code(404);
                $this->render('../Error/404');
            } else {
                http_response_code(503);
                $this->render('index', [
                    'films' => [],
                    'message' => 'Impossible de charger le film. Veuillez réessayer plus tard.',
                ]);
            }
            return;
        }

        $this->render('show', ['film' => $film]);
    }

    // Load films and pass them to the list view.
    public function indexAction(): void
    {
        $films = [];
        $message = '';

        try {
            $configFile = dirname(__DIR__, 2) . '/config.local.json';
            if (!is_readable($configFile)) {
                throw new \RuntimeException('Local configuration unavailable.');
            }
            $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
            $model = new FilmModel(Database::connect($config));
            $films = $model->findAll();
        } catch (\Throwable $error) {
            http_response_code(503);
            $message = 'Impossible de charger les films. Veuillez réessayer plus tard.';
        }

        $this->render('index', ['films' => $films, 'message' => $message]);
            $model = new FilmModel($this->database(), ["id" => $id]);
            $film = [
                "id" => $model->id,
                "title" => $model->title,
                "description" => $model->description,
                "genre_id" => $model->genre_id,
                "genre" => $model->genre,
                "director" => $model->director,
                "duration" => $model->duration,
                "release_year" => $model->release_year,
            ];
        } catch (\RuntimeException | \InvalidArgumentException $error) {
            http_response_code(404);
            $this->render("show", ["film" => null]);
            return;
        } catch (\Throwable $error) {
            http_response_code(503);
            echo "Film details are temporarily unavailable.";
            return;
        }

        $this->render("show", ["film" => $film]);
    }

    /** Render and process the add-film form. */
    public function addAction(): void
    {
        $this->ensureCsrfToken();
        $values = $this->emptyValues();
        $message = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (!$this->validCsrfRequest()) {
                http_response_code(403);
                echo "Invalid request.";
                return;
            }

            $values = $this->submittedValues();
            $validation = $this->validateValues($values);

            if ($validation !== null) {
                http_response_code(422);
                $message = $validation;
            } else {
                try {
                    $db = $this->database();
                    $this->ensureGenreExists($db, (int) $values["genre_id"]);
                    $film = new FilmModel($db, $this->filmFields($values));
                    $id = $film->save();

                    if (!is_int($id)) {
                        throw new \RuntimeException("Film insertion failed.");
                    }

                    header("Location: " . BASE_URI . "/film?id=" . $id, true, 303);
                    exit;
                } catch (\InvalidArgumentException | \RuntimeException $error) {
                    http_response_code(422);
                    $message = $error->getMessage() === "Genre introuvable."
                        ? "The selected genre does not exist."
                        : "The film could not be added.";
                } catch (\Throwable $error) {
                    http_response_code(503);
                    $message = "The film could not be added. Please try again later.";
                }
            }
        } elseif ($_SERVER["REQUEST_METHOD"] !== "GET") {
            http_response_code(405);
            return;
        }

        $this->renderAddOrUpdate("add", $values, $message);
    }

    public function updateAction(): void
    {
        $this->ensureCsrfToken();
        $id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1],
        ]);

        if ($id === false) {
            http_response_code(404);
            $this->render("update", ["film" => null, "genres" => [], "message" => "Film introuvable."]);
            return;
        }

        try {
            $db = $this->database();
            $film = new FilmModel($db, ["id" => $id]);
        } catch (\RuntimeException | \InvalidArgumentException $error) {
            http_response_code(404);
            $this->render("update", ["film" => null, "genres" => [], "message" => "Film introuvable."]);
            return;
        } catch (\Throwable $error) {
            http_response_code(503);
            echo "Film update is temporarily unavailable.";
            return;
        }

        $values = [
            "title" => (string) $film->title,
            "genre_id" => (string) $film->genre_id,
            "description" => (string) ($film->description ?? ""),
            "director" => (string) ($film->director ?? ""),
            "duration" => (string) ($film->duration ?? ""),
            "release_year" => (string) ($film->release_year ?? ""),
        ];
        $message = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (!$this->validCsrfRequest()) {
                http_response_code(403);
                echo "Invalid request.";
                return;
            }

            $values = $this->submittedValues();
            $validation = $this->validateValues($values);

            if ($validation !== null) {
                http_response_code(422);
                $message = $validation;
            } else {
                try {
                    $this->ensureGenreExists($db, (int) $values["genre_id"]);

                    foreach ($this->filmFields($values) as $field => $value) {
                        $film->$field = $value;
                    }

                    if (!$film->save()) {
                        throw new \RuntimeException("Film update failed.");
                    }

                    header("Location: " . BASE_URI . "/film?id=" . $id, true, 303);
                    exit;
                } catch (\InvalidArgumentException | \RuntimeException $error) {
                    http_response_code(422);
                    $message = $error->getMessage() === "Genre introuvable."
                        ? "The selected genre does not exist."
                        : "The film could not be updated.";
                } catch (\Throwable $error) {
                    http_response_code(503);
                    $message = "The film could not be updated. Please try again later.";
                }
            }
        } elseif ($_SERVER["REQUEST_METHOD"] !== "GET") {
            http_response_code(405);
            return;
        }

        $this->renderAddOrUpdate("update", $values, $message, $id, $film);
    }

    public function deleteAction(): void
    {
        $this->ensureCsrfToken();
        $id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1],
        ]);

        if ($id === false) {
            http_response_code(404);
            $this->render("show", ["film" => null]);
            return;
        }

        try {
            $film = new FilmModel($this->database(), ["id" => $id]);
        } catch (\RuntimeException | \InvalidArgumentException $error) {
            http_response_code(404);
            $this->render("show", ["film" => null]);
            return;
        } catch (\Throwable $error) {
            http_response_code(503);
            echo "Film deletion is temporarily unavailable.";
            return;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (!$this->validCsrfRequest()) {
                http_response_code(403);
                echo "Invalid request.";
                return;
            }

            if ($this->request->getPost("confirm_delete") !== "1") {
                http_response_code(422);
                $this->render("delete", [
                    "film" => $film,
                    "message" => "Please confirm that you want to delete this film.",
                ]);
                return;
            }

            try {
                $film->delete();
                header("Location: " . BASE_URI . "/films", true, 303);
                exit;
            } catch (\PDOException $error) {
                http_response_code(409);
                $this->render("delete", [
                    "film" => $film,
                    "message" => "This film cannot be deleted because it is referenced by another record.",
                ]);
                return;
            } catch (\Throwable $error) {
                http_response_code(503);
                echo "The film could not be deleted.";
                return;
            }
        } elseif ($_SERVER["REQUEST_METHOD"] !== "GET") {
            http_response_code(405);
            return;
        }

        $this->render("delete", ["film" => $film, "message" => ""]);
    }

    private function ensureCsrfToken(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
    }

    private function validCsrfRequest(): bool
    {
        $submitted = $this->request->getPost("csrf_token");
        $sessionToken = $_SESSION["csrf_token"] ?? null;

        return is_string($submitted)
            && is_string($sessionToken)
            && hash_equals($sessionToken, $submitted);
    }

    private function database(): \PDO
    {
        $config = json_decode(
            file_get_contents(dirname(__DIR__, 2) . "/config.local.json"),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return Database::connect($config);
    }

    private function emptyValues(): array
    {
        return [
            "title" => "",
            "genre_id" => "",
            "description" => "",
            "director" => "",
            "duration" => "",
            "release_year" => "",
        ];
    }

    private function submittedValues(): array
    {
        $values = $this->emptyValues();

        foreach ($values as $name => $value) {
            $submitted = $this->request->getPost($name);
            $values[$name] = is_string($submitted) ? $submitted : "";
        }

        return $values;
    }

    private function validateValues(array $values): ?string
    {
        $title = trim($values["title"]);
        $genreId = filter_var($values["genre_id"], FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1],
        ]);
        $director = trim($values["director"]);
        $duration = $values["duration"] === ""
            ? null
            : filter_var($values["duration"], FILTER_VALIDATE_INT, [
                "options" => ["min_range" => 1, "max_range" => 32767],
            ]);
        $releaseYear = $values["release_year"] === ""
            ? null
            : filter_var($values["release_year"], FILTER_VALIDATE_INT, [
                "options" => ["min_range" => 1888, "max_range" => 2100],
            ]);

        if ($title === "" || mb_strlen($title, "UTF-8") > 255) {
            return "Title is required and must contain 255 characters or fewer.";
        }

        if ($genreId === false) {
            return "Please choose a valid genre.";
        }

        if (mb_strlen($director, "UTF-8") > 100) {
            return "Director name must contain 100 characters or fewer.";
        }

        if ($duration === false) {
            return "Duration must be between 1 and 32767 minutes.";
        }

        if ($releaseYear === false) {
            return "Release year must be between 1888 and 2100.";
        }

        return null;
    }

    private function ensureGenreExists(\PDO $db, int $genreId): void
    {
        $genre = new GenreModel($db, ["id" => $genreId]);
        if ($genre->id <= 0) {
            throw new \InvalidArgumentException("Genre introuvable.");
        }
    }

    private function filmFields(array $values): array
    {
        $duration = $values["duration"] === ""
            ? null
            : (int) $values["duration"];
        $releaseYear = $values["release_year"] === ""
            ? null
            : (int) $values["release_year"];

        return [
            "genre_id" => (int) $values["genre_id"],
            "title" => trim($values["title"]),
            "description" => trim($values["description"]) === "" ? null : trim($values["description"]),
            "director" => trim($values["director"]) === "" ? null : trim($values["director"]),
            "duration" => $duration,
            "release_year" => $releaseYear,
        ];
    }

    private function renderAddOrUpdate(string $view, array $values, string $message, ?int $id = null, ?FilmModel $film = null): void
    {
        try {
            $genres = (new GenreModel($this->database()))->findAll();
        } catch (\Throwable $error) {
            http_response_code(503);
            echo "Genres are temporarily unavailable.";
            return;
        }

        $scope = [
            "genres" => $genres,
            "values" => $values,
            "message" => $message,
        ];

        if ($id !== null) {
            $scope["id"] = $id;
        }

        $scope["film"] = $film;

        $this->render($view, $scope);
    }
}
