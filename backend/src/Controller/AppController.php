<?php

namespace Controller;

use Core\Controller;

class AppController extends Controller
{
    public function indexAction(): void
    {
        $this->render('index', [
            'welcome_text' => 'Hello Epitech',
            'names' => ['Ali', 'Sara'],
        ]);
    }
}
