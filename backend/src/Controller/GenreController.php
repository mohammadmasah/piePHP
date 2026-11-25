<?php

namespace Controller;

use Core\Controller;

// Handle genre actions through the base MVC controller.
class GenreController extends Controller
{
    // Validate the submitted name before displaying the form.
    public function addAction(): void
    {
        $name = '';
        $message = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $submittedName = $this->request->getPost('name');
            $name = is_string($submittedName) ? trim($submittedName) : '';

            if ($name === '' || !mb_check_encoding($name, 'UTF-8') || mb_strlen($name, 'UTF-8') > 100) {
                http_response_code(422);
                $message = 'Le nom du genre doit contenir entre 1 et 100 caractères.';
            } else {
                $message = 'Nom valide. Aucun genre n’a encore été enregistré.';
            }
        }

        $this->render('add', ['name' => $name, 'message' => $message]);
    }
}
