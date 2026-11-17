<?php

namespace Core;

class Request
{
    public function getPostParams()
    {
        return $this->cleanInput($_POST);
    }

    public function getQueryParams()
    {
        return $this->cleanInput($_GET);
    }

    private function cleanInput($params)
    {
        foreach ($params as $key => $value) {
            if (is_array($value)) {
                $params[$key] = $this->cleanInput($value);
            } elseif (is_string($value)) {
                $params[$key] = trim($value);
            }
        }
        return $params;
    }
}