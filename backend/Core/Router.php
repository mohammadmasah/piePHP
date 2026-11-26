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
     * @return array{controller: string, action: string}null
     */

    public static function get($url)
    {
        if (isset(self::$routes[$url])) {
            return self::$routes[$url];
        }
        return null;
    }
}