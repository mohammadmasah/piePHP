<?php

namespace src\Controller;

use Core\Controller;

class UserController extends Controller
{
    public function loginAction()
    {
        $this->render('login');
    }
}