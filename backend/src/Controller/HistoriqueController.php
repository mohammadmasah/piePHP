<?php

namespace Controller;

use Core\Controller;
use Core\Database;
use Model\HistoriqueModel;

// Handle watch-history actions through the base MVC controller.
class HistoriqueController extends Controller
{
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
