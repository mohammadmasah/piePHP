<?php

namespace src\Controller;

use Core\Controller;

class UserController extends Controller
{
    public function loginAction()
    {
        $postParams = $this->request->getPostParams();
        $email = $postParams["email"] ?? "";

        $this->render("login", [
            "email" => $email,
        ]);
    }
}