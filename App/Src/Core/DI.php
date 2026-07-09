<?php

namespace App\Src\Core;

use Exception;


class DI
{

    private array $config;

    private array $instances = [];

    public function __construct()
    {
        $services = require_once(__DIR__ . '/../config/services.php');
        $this->config = $services;
    }

    public function get(string $name)
    {
        if (array_key_exists($name, $this->instances)) {
            return $this->instances[$name];
        }

        if (array_key_exists($name, $this->config)) {
            return $this->injectDepenecies($name);
        } else {
            throw new Exception("Сервис '$name' не найден");
        }
    }

    private function injectDepenecies(string $name)
    {

        if (isset($this->instances[$name])) {
            return $this->instances[$name];
        }

        $builtDependencies = [];

        $depends = $this->config[$name]['dependencies'];

        if ($depends) {
            foreach ($depends as $dependence) {

                $dep = $this->injectDepenecies($dependence);

                $builtDependencies[] = $dep;
            }
        }

        $fullClassName = $this->config[$name]['path'] . $name;

        $instance = new $fullClassName(...$builtDependencies);

        $this->instances[$name] = $instance;

        return $instance;
    }
}
