<?php

namespace App\Src\Core;

class Request
{

    private string $url, $method;
    private $data;

    public function __construct($data, string $url, string $method)
    {
        $this->url  = $url;
        $this->data = $data;
        $this->method = $method;
    }

    public function getData()
    {
        return $this->data;
    }

    public function getRoute()
    {
        return $this->url;
    }


    public function getMethod()
    {
        return $this->method;
    }
}
