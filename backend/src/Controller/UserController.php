<?php

namespace Controller;

class UserController
{
    public function registerAction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = $_POST['first_name'] ?? '';
            $lastName = $_POST['last_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            echo 'Demande reçue. Aucun compte n’a encore été créé.';
            return;
        } else {
            echo 'Opps ⚠️';
        }

        require dirname(__DIR__) . '/View/User/register.php';
    }
}
