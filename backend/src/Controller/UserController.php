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

            foreach ([$firstName, $lastName, $email, $password] as $field) {
                if (!is_string($field) || trim($field) === '') {
                    http_response_code(422);
                    echo 'Veuillez remplir tous les champs avec des valeurs textuelles.';
                    return;
                }
            }

            $firstName = trim($firstName);
            $lastName = trim($lastName);
            $namePattern = "/\A[\p{L}\p{M}]+([ '\x{2019}\x{200C}\-][\p{L}\p{M}]+)*\z/u";
            foreach ([$firstName, $lastName] as $name) {
                if (mb_strlen($name, 'UTF-8') > 20 || preg_match($namePattern, $name) !== 1) {
                    http_response_code(422);
                    echo 'Le prénom et le nom doivent contenir au maximum 20 caractères : lettres, espaces, apostrophes ou tirets.';
                    return;
                }
            }

            $email = trim($email);
            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                http_response_code(422);
                echo 'Veuillez saisir une adresse email valide.';
                return;
            }

            $passwordPattern = '/\A(?=.*[A-Z])(?=.*[0-9])(?=.*[^\p{L}\p{N}\s]).{8,30}\z/u';
            if (preg_match($passwordPattern, $password) !== 1) {
                http_response_code(422);
                echo 'Le mot de passe doit contenir 8 à 30 caractères, une majuscule, un chiffre et un caractère spécial.';
                return;
            }

            $passwordHash = password_hash($password, PASSWORD_ARGON2ID);

            echo 'Demande reçue. Aucun compte n’a encore été créé.';
            return;
        } else {
            echo 'Opps ⚠️';
        }

        require dirname(__DIR__) . '/View/User/register.php';
    }
}
