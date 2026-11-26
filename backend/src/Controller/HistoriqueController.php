<?php

namespace Controller;

use Core\Controller;
use Core\Database;
use Model\HistoriqueModel;
use Model\FilmModel;

// Handle watch-history actions through the base MVC controller.
class HistoriqueController extends Controller
{
    // Remove an owned history entry through a protected POST request.
    public function deleteAction(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId === false) {
            header('Location: ' . BASE_URI . '/login', true, 303);
            return;
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }

        $token = $this->request->getPost('csrf_token');
        $sessionToken = $_SESSION['csrf_token'] ?? null;
        if (!is_string($token) || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
            http_response_code(403);
            $this->render('index', ['historiques' => [], 'message' => 'Requête invalide. Rechargez votre historique.']);
            return;
        }
        $id = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            http_response_code(404);
            $this->render('../Error/404');
            return;
        }

        try {
            $configFile = dirname(__DIR__, 2) . '/config.local.json';
            if (!is_readable($configFile)) {
                throw new \RuntimeException('Local configuration unavailable.');
            }
            $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
            $model = new HistoriqueModel(Database::connect($config));
            if (!$model->deleteForUser($id, $userId)) {
                http_response_code(404);
                $this->render('../Error/404');
                return;
            }
        } catch (\Throwable $error) {
            http_response_code(503);
            $this->render('index', ['historiques' => [], 'message' => 'Impossible de retirer le film. Veuillez réessayer plus tard.']);
            return;
        }

        header('Location: ' . BASE_URI . '/historique', true, 303);
    }

    // Record a watched film for the authenticated user only.
    public function addAction(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId === false) {
            header('Location: ' . BASE_URI . '/login', true, 303);
            return;
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }

        $token = $this->request->getPost('csrf_token');
        $sessionToken = $_SESSION['csrf_token'] ?? null;
        if (!is_string($token) || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
            http_response_code(403);
            $this->render('index', ['historiques' => [], 'message' => 'Requête invalide. Rechargez la fiche du film.']);
            return;
        }
        $filmId = filter_var($this->request->getPost('film_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($filmId === false) {
            http_response_code(404);
            $this->render('../Error/404');
            return;
        }

        try {
            $configFile = dirname(__DIR__, 2) . '/config.local.json';
            if (!is_readable($configFile)) {
                throw new \RuntimeException('Local configuration unavailable.');
            }
            $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
            $db = Database::connect($config);
            new FilmModel($db, ['id' => $filmId]);
            $historique = new HistoriqueModel($db, ['user_id' => $userId, 'film_id' => $filmId]);
            $historique->save();
        } catch (\Throwable $error) {
            if ($error instanceof \RuntimeException && $error->getMessage() === 'Enregistrement introuvable.') {
                http_response_code(404);
                $this->render('../Error/404');
            } else {
                $duplicate = $error instanceof \PDOException
                    && ($error->errorInfo[0] ?? null) === '23000'
                    && (int) ($error->errorInfo[1] ?? 0) === 1062;
                http_response_code($duplicate ? 409 : 503);
                $this->render('index', [
                    'historiques' => [],
                    'message' => $duplicate ? 'Ce film est déjà dans votre historique.' : 'Impossible d’ajouter le film. Veuillez réessayer plus tard.',
                ]);
            }
            return;
        }

        header('Location: ' . BASE_URI . '/historique', true, 303);
    }

    // Use the authenticated session, never a user ID from the URL.
    public function indexAction(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId === false) {
            header('Location: ' . BASE_URI . '/login', true, 303);
            return;
        }

        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $historiques = [];
        $message = '';

        try {
            $configFile = dirname(__DIR__, 2) . '/config.local.json';
            if (!is_readable($configFile)) {
                throw new \RuntimeException('Local configuration unavailable.');
            }
            $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
            $model = new HistoriqueModel(Database::connect($config));
            $historiques = $model->findByUserId($userId);
        } catch (\Throwable $error) {
            http_response_code(503);
            $message = 'Impossible de charger votre historique. Veuillez réessayer plus tard.';
        }

        $this->render('index', ['historiques' => $historiques, 'message' => $message]);
    }
}
