<?php

namespace Controller;

use Core\Controller;
use Core\Database;
use Model\FilmModel;

// Handle film actions through the base MVC controller.
class FilmController extends Controller
{
    // Load one film and its genre, or return a missing-film response.
    public function showAction(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (isset($_SESSION['user_id']) && !isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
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
    }
}
