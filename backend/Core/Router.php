<?php

namespace Core;

class Router
{
    private static $routes = [];

    /**
     * Registers a route path and its controller/action target.
     * 
     * @param string $url Route path.
     * @param array{controller: string, action: string} $route Route target.
     */

    public static function connect($url, $route)
    {
        self::$routes[$url] = $route;
    }


    /**
     * Returns the target for a registered path or null when no route matches.
     * 
     * @param string $url Route path.
     * @return array{controller: string, action: string}|null
     */

    public static function get(string $url): ?array
    {
        if (isset(self::$routes[$url])) {
            return self::$routes[$url];
        }

        if (!preg_match('~^/([a-z][a-z0-9]*)(?:/([a-z][a-z0-9]*))?$~iD', $url, $parts)) {
            return null;
        }

        return [
            'controller' => ucfirst($parts[1]),
            'action' => $parts[2] ?? 'index',
        ];
    }
}