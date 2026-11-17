<?php

namespace Core;

class Request
{
    public function getPost(string $name): mixed
    {
        return $_POST[$name] ?? '';
    }
}
