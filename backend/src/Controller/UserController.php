<?php

namespace Controller;

use Core\Controller;
use Core\Database;
use Model\UserModel;

class UserController extends Controller
{
    /** Handles the legacy user-add route by delegating to the registration. */
    public function addAction(): void
    {
        $this->registerAction();
    }

    /** Validates registration input, stores a password hash and renders the result. */
    public function registerAction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = $this->request->getPost('first_name');
            $lastName = $this->request->getPost('last_name');
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            foreach ([$firstName, $lastName, $email, $password] as $field) {
                if (!is_string($field) || trim($field) === '') {
                    http_response_code(422);
                    $message = 'Please complete all required fields.';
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
                    $message = 'First and last names must be 20 characters or fewer and may contain letters, spaces, apostrophes, or hyphens.';
                    require dirname(__DIR__) . '/View/User/register.php';
                    return;
                }
            }

            $email = trim($email);
            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                http_response_code(422);
                $message = 'Please enter a valid email address.';
                require dirname(__DIR__) . '/View/User/register.php';
                return;
            }

            $passwordPattern = '/\A(?=.*[A-Z])(?=.*[0-9])(?=.*[^\p{L}\p{N}\s]).{8,30}\z/u';
            if (preg_match($passwordPattern, $password) !== 1) {
                http_response_code(422);
                $message = 'Password must be 8-30 characters long and include an uppercase letter, a number and a special character.';
                require dirname(__DIR__) . '/View/User/register.php';
                return;
            }

            $passwordHash = password_hash($password, PASSWORD_ARGON2ID);

            try {
                $configFile = dirname(__DIR__, 2) . '/config.local.json';
                if (!is_readable($configFile)) {
                    throw new \RuntimeException('Local configuration unavailable.');
                }

                $config = json_decode(file_get_contents($configFile), true, 512, JSON_THROW_ON_ERROR);
                $db = Database::connect($config);
                $params = [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'password' => $passwordHash,
                ];
                $userModel = new UserModel($db, $params);
                $userModel->save();
            } catch (\Throwable $error) {
                if (
                    $error instanceof \PDOException
                    && ($error->errorInfo[0] ?? null) === '23000'
                    && (int) ($error->errorInfo[1] ?? 0) === 1062
                ) {
                    http_response_code(409);
                    $message = 'This email address is already in use.';
                    require dirname(__DIR__) . '/View/User/register.php';
                    return;
                }

                http_response_code(503);
                $message = 'The service is temporarily unavailable. Please try again later.';
                require dirname(__DIR__) . '/View/User/register.php';
                return;
            }

            http_response_code(201);
            $registrationSucceeded = true;
            $message = 'Your account has been successfully created.';
            require dirname(__DIR__) . '/View/User/register.php';
            return;
        }

        require dirname(__DIR__) . '/View/User/register.php';
    }


    /** Shows the signed-in user's profile or redirects unauthenticated requests. */
    public function showAction(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION["user_id"])) {
            header("Location: " . BASE_URI . "/login", true, 303);
            exit;
        }

        if (!isset($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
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


    public function updateAction(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION["user_id"])) {
            header("Location: " . BASE_URI . "/login", true, 303);
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $email = $this->request->getPost("email");
        $password = $this->request->getPost("password");
        $firstName = $this->request->getPost("first_name");
        $lastName = $this->request->getPost("last_name");
        $csrfToken = $this->request->getPost("csrf_token");
        $sessionToken = $_SESSION["csrf_token"] ?? null;

        if (
            !is_string($csrfToken)
            || !is_string($sessionToken)
            || !hash_equals($sessionToken, $csrfToken)
        ) {
            http_response_code(403);
            echo "Invalid request.";
            return;
        }

        if (!is_string($email) || filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false) {
            http_response_code(422);
            $this->renderProfileMessage(
                (int) $_SESSION["user_id"],
                "Please enter a valid email address.",
                "alert"
            );
            return;
        }

        $namePattern = "/\A[\p{L}\p{M}]+([ '\x{2019}\x{200C}\-][\p{L}\p{M}]+)*\z/u";

        if (
            !is_string($firstName)
            || !is_string($lastName)
            || trim($firstName) === ""
            || trim($lastName) === ""
        ) {
            http_response_code(422);
            $this->renderProfileMessage(
                (int) $_SESSION["user_id"],
                "Please enter a valid first and last name.",
                "alert"
            );
            return;
        }

        $firstName = trim($firstName);
        $lastName = trim($lastName);

        foreach ([$firstName, $lastName] as $name) {
            if (mb_strlen($name, "UTF-8") > 20 || preg_match($namePattern, $name) !== 1) {
                http_response_code(422);
                $this->renderProfileMessage(
                    (int) $_SESSION["user_id"],
                    "Names must contain 20 characters or fewer and valid name characters.",
                    "alert"
                );
                return;
            }
        }

        $email = trim($email);
        $passwordHash = null;

        if (is_string($password) && trim($password) !== "") {
            $passwordPattern = "/\A(?=.*[A-Z])(?=.*[0-9])(?=.*[^\p{L}\p{N}\s]).{8,30}\z/u";

            if (preg_match($passwordPattern, $password) !== 1) {
                http_response_code(422);
                $this->renderProfileMessage(
                    (int) $_SESSION["user_id"],
                    "Password must be 8-30 characters and include an uppercase letter, a number and a special character.",
                    "alert"
                );
                return;
            }

            $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        }

        try {
            $config = json_decode(
                file_get_contents(dirname(__DIR__, 2) . "/config.local.json"),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $userModel = new UserModel(Database::connect($config));
            $currentUser = $userModel->findById((int) $_SESSION["user_id"]);

            if ($currentUser === null) {
                unset($_SESSION["user_id"]);
                header("Location: " . BASE_URI . "/login", true, 303);
                exit;
            }

            $userModel->update(
                (int) $_SESSION["user_id"],
                $firstName,
                $lastName,
                $email,
                $passwordHash
            );
        } catch (\PDOException $error) {
            if (
                ($error->errorInfo[0] ?? null) === "23000"
                && (int) ($error->errorInfo[1] ?? 0) === 1062
            ) {
                http_response_code(409);
                $this->renderProfileMessage(
                    (int) $_SESSION["user_id"],
                    "This email address is already in use.",
                    "alert"
                );
                return;
            }

            http_response_code(503);
            $this->renderProfileMessage(
                (int) $_SESSION["user_id"],
                "The profile could not be updated.",
                "alert"
            );
            return;
        } catch (\Throwable $error) {
            http_response_code(503);
            $this->renderProfileMessage(
                (int) $_SESSION["user_id"],
                "The profile could not be updated.",
                "alert"
            );
            return;
        }

        header("Location: " . BASE_URI . "/profile", true, 303);
        exit;
    }


    private function renderProfileMessage(int $userId, string $message, string $messageRole = "status"): void
    {
        try {
            $config = json_decode(
                file_get_contents(dirname(__DIR__, 2) . "/config.local.json"),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $userModel = new UserModel(Database::connect($config));
            $user = $userModel->findById($userId);

            if ($user === null) {
                unset($_SESSION["user_id"]);
                header("Location: " . BASE_URI . "/login", true, 303);
                exit;
            }
        } catch (\Throwable $error) {
            http_response_code(503);
            echo "Profile is temporarily unavailable.";
            return;
        }

        $this->render("show", [
            "user" => $user,
            "message" => $message,
            "messageRole" => $messageRole,
        ]);
    }


    public function deleteAction(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION["user_id"])) {
            header("Location: " . BASE_URI . "/login", true, 303);
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $csrfToken = $this->request->getPost("csrf_token");
        $sessionToken = $_SESSION["csrf_token"] ?? null;

        if (
            !is_string($csrfToken)
            || !is_string($sessionToken)
            || !hash_equals($sessionToken, $csrfToken)
        ) {
            http_response_code(403);
            echo "Invalid request.";
            return;
        }

        if ($this->request->getPost("confirm_delete") !== "1") {
            http_response_code(422);
            $this->renderProfileMessage(
                (int) $_SESSION["user_id"],
                "You must confirm the account deletion",
                "alert"
            );
            return;
        }

        try {
            $config = json_decode(
                file_get_contents(dirname(__DIR__, 2) . "/config.local.json"),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $userModel = new UserModel(Database::connect($config));
            $deleted = $userModel->delete((int) $_SESSION["user_id"]);

            if (!$deleted) {
                http_response_code(404);
                return;
            }
        } catch (\Throwable $error) {
            http_response_code(503);
            $this->renderProfileMessage(
                (int) $_SESSION["user_id"],
                "The account could not be deleted",
                "alert"
            );
            return;
        }

        $this->logoutAction();
    }


    /** Requires POST, clears the authenticated session and redirects to login. */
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


    /** Renders the login form or authenticates a POST and starts a session. */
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
