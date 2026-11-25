<?php

namespace Controller;

use Core\Controller;
use Core\Database;
use Model\FilmModel;

// Handle film actions through the base MVC controller.
class FilmController extends Controller
{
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
