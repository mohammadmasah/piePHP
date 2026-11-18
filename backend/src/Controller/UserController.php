<?php

namespace Controller;

use Core\Controller;
use Core\Database;
use Core\Request;
use Model\UserModel;

class UserController extends Controller
{
    public function addAction(): void
    {
        $this->registerAction();
    }

    public function registerAction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $request = new Request();
            $firstName = $request->getPost('first_name');
            $lastName = $request->getPost('last_name');
            $email = $request->getPost('email');
            $password = $request->getPost('password');

            foreach ([$firstName, $lastName, $email, $password] as $field) {
                if (!is_string($field) || trim($field) === '') {
                    http_response_code(422);
                    $message = 'Veuillez remplir tous les champs avec des valeurs textuelles.';
                    require dirname(__DIR__) . '/View/User/register.php';
                    return;
                }
            }

            $firstName = trim($firstName);
            $lastName = trim($lastName);
            $namePattern = "/\A[\p{L}\p{M}]+([ '\x{2019}\x{200C}\-][\p{L}\p{M}]+)*\z/u";
            foreach ([$firstName, $lastName] as $name) {
                if (mb_strlen($name, 'UTF-8') > 20 || preg_match($namePattern, $name) !== 1) {
                    http_response_code(422);
                    $message = 'Le prénom et le nom doivent contenir au maximum 20 caractères : lettres, espaces, apostrophes ou tirets.';
                    require dirname(__DIR__) . '/View/User/register.php';
                    return;
                }
            }

            $email = trim($email);
            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                http_response_code(422);
                $message = 'Veuillez saisir une adresse email valide.';
                require dirname(__DIR__) . '/View/User/register.php';
                return;
            }

            $passwordPattern = '/\A(?=.*[A-Z])(?=.*[0-9])(?=.*[^\p{L}\p{N}\s]).{8,30}\z/u';
            if (preg_match($passwordPattern, $password) !== 1) {
                http_response_code(422);
                $message = 'Le mot de passe doit contenir 8 à 30 caractères, une majuscule, un chiffre et un caractère spécial.';
                require dirname(__DIR__) . '/View/User/register.php';
                return;
            }

            $passwordHash = password_hash($password, PASSWORD_ARGON2ID);

            try {
                $configFile = dirname(__DIR__, 2) . '/config.local.json';
                if (!is_readable($configFile)) {
                    throw new \RuntimeException('Configuration locale indisponible.');
                }

                $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
                $db = Database::connect($config);
                $userModel = new UserModel($db);
                $userModel->save($firstName, $lastName, $email, $passwordHash);
            } catch (\Throwable $error) {
                if (
                    $error instanceof \PDOException
                    && ($error->errorInfo[0] ?? null) === '23000'
                    && (int) ($error->errorInfo[1] ?? 0) === 1062
                ) {
                    http_response_code(409);
                    $message = 'Cette adresse email est déjà utilisée.';
                    require dirname(__DIR__) . '/View/User/register.php';
                    return;
                }

                http_response_code(503);
                $message = 'Le service est temporairement indisponible. Veuillez réessayer plus tard.';
                require dirname(__DIR__) . '/View/User/register.php';
                return;
            }

            http_response_code(201);
            $registrationSucceeded = true;
            $message = 'Votre compte a été créé avec succès.';
            require dirname(__DIR__) . '/View/User/register.php';
            return;
        }

        require dirname(__DIR__) . '/View/User/register.php';
    }


    public function showAction(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION["user_id"])) {
            header("Location: " . BASE_URI . "/login", true, 303);
            exit;
        }

        try {
            $configPath = dirname(__DIR__, 2) . "/config.local.json";
            $config = json_decode(
                file_get_contents($configPath),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $userModel = new UserModel(Database::connect($config));
            $user = $userModel->findById((int) $_SESSION["user_id"]);
        } catch (\Throwable $error) {
            http_response_code(503);
            echo "Profile is temporarily unavailable.";
            return;
        }

        if ($user === null) {
            unset($_SESSION["user_id"]);
            header("Location: " . BASE_URI . "/login", true, 303);
            exit;
        }

        $this->render("show", [
            "user" => $user,
        ]);
    }


    public function logoutAction(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION = [];

        $cookieParams = session_get_cookie_params();

        setcookie(session_name(), "", [
            "expires" => time() - 42000,
            "path" => $cookieParams["path"],
            "domain" => $cookieParams["domain"],
            "secure" => $cookieParams["secure"],
            "httponly" => $cookieParams["httponly"],
            "samesite" => $cookieParams["samesite"] ?? "Lax",
        ]);

        session_destroy();

        header("Location: " . BASE_URI . "/login", true, 303);
        exit;
    }


    public function loginAction(): void
    {
        if ($_SERVER["REQUEST_METHOD"] === "GET") {
            if (isset($_COOKIE[session_name()])) {
                if (session_status() !== PHP_SESSION_ACTIVE) {
                    session_start();
                }
                if (isset($_SESSION["user_id"])) {
                    header("Location: " . BASE_URI . "/profile", true, 303);
                    exit;
                }
            }
            $this->render("login", ["email" => ""]);
            return;
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $email = $this->request->getPost("email");
        $password = $this->request->getPost("password");

        if (
            !is_string($email) 
            || !is_string($password) 
            || trim($email) === ""
            || trim($password) === ""
            || filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false
        ) {
            http_response_code(422);
            $this->render("login", [
                "email" => is_string($email) ? trim($email) : "",
                "errorMessage" => "Please enter a valid email and password.",
            ]);
            return;
        }

        $email = trim($email);

        try {
            $configPath = dirname(__DIR__, 2) . "/config.local.json";
            $config = json_decode(
                file_get_contents($configPath),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $userModel = new UserModel(Database::connect($config));
            $user = $userModel->findByEmail($email);
        } catch (\Throwable $error) {
            http_response_code(503);
            $this->render("login", [
                "email" => $email,
                "errorMessage" => "Login service is temporarily unavailable.",
            ]);
            return;
        }

        if ($user === null || !password_verify($password, $user["password"])) {
            http_response_code(401);
            $this->render("login", [
                "email" => $email,
                "errorMessage" => "Invalid email or password.",
            ]);
            return;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];

        header("Location: " . BASE_URI . "/profile", true, 303);
        exit;
    }

}
