<?php

namespace App\Src\Middlewares;

use App\Src\Core\Request;
use App\Src\Core\Response;
use Exception;

class AdminMiddleware extends BaseMiddleware
{
    public static function check(Request $request)
    {
        if (!isset($_SESSION['user_id'])) {
            $response = new Response();
            $response->setHeaders("HTTP/1.1 404 Not Found");
            $response->setData([
                'status' => 'error',
                'message' => 'Необходима авторизация'
            ]);
            return $response;
        }

        if ($_SESSION['user_role'] !== 'admin') {
            $response = new Response();
            $response->setHeaders("HTTP/1.1 403 Forbidden");
            $response->setData([
                'status' => 'error',
                'message' => 'Доступ только для администраторов'
            ]);
            return $response;
        }

        return true;
    }
}
