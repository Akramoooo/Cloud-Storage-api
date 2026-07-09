<?php

namespace App\Src\Core;

class Response
{

    private array $data = [];
    private int $statusCode = 200;

    public function setData(array $data)
    {
        $this->data = $data;
    }

    public function setHeaders(string $header)
    {
        header($header);
    }

    public function setStatusCode(int $code)
    {
        $this->statusCode = $code;
    }

    public function send()
    {
        http_response_code($this->statusCode);
        $this->setHeaders('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->data, JSON_UNESCAPED_UNICODE);
    }
}
