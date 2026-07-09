<?php

namespace App\Src\Services;


class Route
{
    public static function get(string $route): array | null
    {
        $routes = require(__DIR__ . '/../config/routes.php');

        if (array_key_exists($route, $routes)) {
            return $routes[$route];
        }

        return null;
    }
}
