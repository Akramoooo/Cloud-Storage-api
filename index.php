<?php

session_start();

use App\Src\Core\App;
use App\Src\Core\Request;
use App\Src\Core\Router;

require_once "autoload.php";

$envs = file('.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($envs as $env) {
    putenv($env);
}

App::getInstance();

$url = $_SERVER['REQUEST_URI'] ?? '/';

if (false !== $pos = strpos($url, '?')) {
    $url = substr($url, 0, $pos);
}

$method = $_SERVER['REQUEST_METHOD'];
$data = [];


switch ($method) {
    case 'POST':
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        if (stripos($contentType, 'application/json') !== false) {
            $rawBody = file_get_contents('php://input');
            $data = json_decode($rawBody, true);
            if (!is_array($data)) $data = [];
        } else {
            $data = array_merge($_POST, $_FILES);
        }
        break;

    case 'GET':
        $data = $_GET;
        break;

    case 'PUT':
        $rawBody = file_get_contents('php://input');
        $data = json_decode($rawBody, true);
        if (!is_array($data)) $data = [];
        break;

    case 'DELETE':
        $urlParts = explode('/', trim($url, '/'));
        $id = end($urlParts);
        $data = array_merge($_GET, ['id' => $id]);
        break;

    default:
        break;
}



$request = new Request($data, $url, $method);

$router = new Router();

try {

    $response = $router->processRequest($request);

    if ($response instanceof \App\Src\Core\Response) {
        $response->send();
    }
} catch (\Throwable $th) {

    http_response_code(500);

    echo '<h3 style="margin-top: 0;">Произошла ошибка в приложении:</h3>';
    echo '<p><b>Сообщение:</b> ' . $th->getMessage() . '</p>';
    echo '<p><b>Файл:</b> ' . $th->getFile() . ' (строка ' . $th->getLine() . ')</p>';

    die();
}
