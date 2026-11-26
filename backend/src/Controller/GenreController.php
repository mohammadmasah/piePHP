<?php

namespace Controller;

use Core\Controller;
use Core\Database;
use Model\GenreModel;

// Handle genre actions through the base MVC controller.
class GenreController extends Controller
{
    // Show confirmation on GET and delete only on POST.
    public function deleteAction(): void
    {
        if (!$this->authorizeWrite()) {
            return;
        }

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            http_response_code(404);
            $this->render('index', ['genres' => [], 'message' => 'Genre introuvable.']);
            return;
        }

        try {
            $configFile = dirname(__DIR__, 2) . '/config.local.json';
            if (!is_readable($configFile)) {
                throw new \RuntimeException('Local configuration unavailable.');
            }
            $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
            $genre = new GenreModel(Database::connect($config), ['id' => $id]);
        } catch (\Throwable $error) {
            $notFound = $error instanceof \RuntimeException
                && $error->getMessage() === 'Enregistrement introuvable.';
            http_response_code($notFound ? 404 : 503);
            $this->render('index', [
                'genres' => [],
                'message' => $notFound ? 'Genre introuvable.' : 'Impossible de charger le genre. Veuillez réessayer plus tard.',
            ]);
            return;
        }

        $message = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            try {
                if (!$genre->delete()) {
                    throw new \RuntimeException('Genre deletion failed.');
                }
                header('Location: ' . BASE_URI . '/genres', true, 303);
                return;
            } catch (\Throwable $error) {
                if ($error instanceof \PDOException
                    && ($error->errorInfo[0] ?? null) === '23000'
                    && (int) ($error->errorInfo[1] ?? 0) === 1451) {
                    http_response_code(409);
                    $message = 'Ce genre est utilisé par des films et ne peut pas être supprimé.';
                } else {
                    http_response_code(503);
                    $message = 'Impossible de supprimer le genre. Veuillez réessayer plus tard.';
                }
            }
        }

        $this->render('delete', ['id' => $id, 'name' => $genre->name, 'message' => $message]);
    }

    // Load the selected genre to prefill the edit form.
    public function updateAction(): void
    {
        if (!$this->authorizeWrite()) {
            return;
        }

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            http_response_code(404);
            $this->render('index', ['genres' => [], 'message' => 'Genre introuvable.']);
            return;
        }

        try {
            $configFile = dirname(__DIR__, 2) . '/config.local.json';
            if (!is_readable($configFile)) {
                throw new \RuntimeException('Local configuration unavailable.');
            }
            $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
            $genre = new GenreModel(Database::connect($config), ['id' => $id]);
        } catch (\Throwable $error) {
            $notFound = $error instanceof \RuntimeException
                && $error->getMessage() === 'Enregistrement introuvable.';
            http_response_code($notFound ? 404 : 503);
            $this->render('index', [
                'genres' => [],
                'message' => $notFound ? 'Genre introuvable.' : 'Impossible de charger le genre. Veuillez réessayer plus tard.',
            ]);
            return;
        }

        $name = $genre->name;
        $message = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $submittedName = $this->request->getPost('name');
            $name = is_string($submittedName) ? trim($submittedName) : '';

            if ($name === '' || !mb_check_encoding($name, 'UTF-8') || mb_strlen($name, 'UTF-8') > 100) {
                http_response_code(422);
                $message = 'Le nom du genre doit contenir entre 1 et 100 caractères.';
            } else {
                try {
                    if ($name !== $genre->name) {
                        $genre->name = $name;
                        if (!$genre->save()) {
                            throw new \RuntimeException('Genre update failed.');
                        }
                    }
                    $message = 'Le genre a été modifié avec succès.';
                } catch (\Throwable $error) {
                    if ($error instanceof \PDOException
                        && ($error->errorInfo[0] ?? null) === '23000'
                        && (int) ($error->errorInfo[1] ?? 0) === 1062) {
                        http_response_code(409);
                        $message = 'Ce genre existe déjà.';
                    } else {
                        http_response_code(503);
                        $message = 'Impossible de modifier le genre. Veuillez réessayer plus tard.';
                    }
                }
            }
        }

        $this->render('update', ['id' => $id, 'name' => $name, 'message' => $message]);
    }

    // Load genres for the management page.
    public function indexAction(): void
    {
        $genres = [];
        $message = '';

        try {
            $configFile = dirname(__DIR__, 2) . '/config.local.json';
            if (!is_readable($configFile)) {
                throw new \RuntimeException('Local configuration unavailable.');
            }
            $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
            $model = new GenreModel(Database::connect($config));
            $genres = $model->findAll();
        } catch (\Throwable $error) {
            http_response_code(503);
            $message = 'Impossible de charger les genres. Veuillez réessayer plus tard.';
        }

        $this->render('index', ['genres' => $genres, 'message' => $message]);
    }

    // Validate and save the submitted genre through the model.
    public function addAction(): void
    {
        if (!$this->authorizeWrite()) {
            return;
        }

        $name = '';
        $message = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $submittedName = $this->request->getPost('name');
            $name = is_string($submittedName) ? trim($submittedName) : '';

            if ($name === '' || !mb_check_encoding($name, 'UTF-8') || mb_strlen($name, 'UTF-8') > 100) {
                http_response_code(422);
                $message = 'Le nom du genre doit contenir entre 1 et 100 caractères.';
            } else {
                try {
                    $configFile = dirname(__DIR__, 2) . '/config.local.json';
                    if (!is_readable($configFile)) {
                        throw new \RuntimeException('Local configuration unavailable.');
                    }
                    $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
                    $db = Database::connect($config);
                    $genre = new GenreModel($db, ['name' => $name]);
                    $genre->save();

                    http_response_code(201);
                    $message = 'Le genre a été ajouté avec succès.';
                    $name = '';
                } catch (\Throwable $error) {
                    if ($error instanceof \PDOException
                        && ($error->errorInfo[0] ?? null) === '23000'
                        && (int) ($error->errorInfo[1] ?? 0) === 1062) {
                        http_response_code(409);
                        $message = 'Ce genre existe déjà.';
                    } else {
                        http_response_code(503);
                        $message = 'Le service est temporairement indisponible. Veuillez réessayer plus tard.';
                    }
                }
            }
        }

        $this->render('add', ['name' => $name, 'message' => $message]);
    }

    // Require authentication and verify POST requests before any database access.
    private function authorizeWrite(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId === false) {
            header('Location: ' . BASE_URI . '/login', true, 303);
            return false;
        }

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (!in_array($method, ['GET', 'POST'], true)) {
            http_response_code(405);
            header('Allow: GET, POST');
            return false;
        }

        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        if ($method === 'POST') {
            $token = $this->request->getPost('csrf_token');
            $sessionToken = $_SESSION['csrf_token'];
            if (!is_string($token) || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
                http_response_code(403);
                $this->render('index', [
                    'genres' => [],
                    'message' => 'Requête invalide. Rechargez le formulaire puis réessayez.',
                ]);
                return false;
            }
        }

        return true;
    }
}
