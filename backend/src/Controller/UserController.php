<?php

namespace Controller;

class UserController
{
    public function registerAction(): void
    {
        require dirname(__DIR__) . '/View/User/register.php';
    }
}
