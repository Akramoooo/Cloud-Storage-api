<?php

namespace App\Src\Core;

class App
{

    private static $instance  = null;

    private static $phpDI;

    private function __construct()
    {
        self::$phpDI = new DI();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    // public function register(string $name, string  $service)
    // {
    //     $this->servies[$name] = $service;
    // }

    public static function getService(string $name)
    {
        return self::$phpDI->get($name);
    }
}
