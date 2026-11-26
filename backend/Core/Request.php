<?php

namespace Core;

class Request
{

    /** Returns one submitted POST value, or an empty string when it is absent. 
     * 
     * Returns all submitted POST values without modifying them.
     * 
     * Returns POST values for POST requests and query-string values otherwise.
     * 
     * @return array<string, mixed>
     */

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
        if (($_SERVER["REQUEST_METHOD"] ?? "GET") === "POST") {
            return $this->getPostParams();
        }
        return $_GET;
    }
}