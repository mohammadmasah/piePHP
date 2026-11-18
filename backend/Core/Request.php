<?php

namespace Core;

class Request
{
    public function getPost(string $name): mixed
    {
        return $_POST[$name] ?? '';
    }

    public function getPostParams(): array
    {
        return $_POST;
    }

    public function getQueryParams(): array
    {
        return $_GET;
    }
}