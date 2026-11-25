<?php

namespace Controller;

use Core\Controller;

// Handle genre actions through the base MVC controller.
class GenreController extends Controller
{
    // Display the genre creation form.
    public function addAction(): void
    {
        $this->render('add');
    }
}
