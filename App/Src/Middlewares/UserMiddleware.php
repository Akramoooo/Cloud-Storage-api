<?php

namespace App\Src\Middlewares;

use App\Src\Core\Request;
use App\Src\Core\Response;

class UserMiddleware extends BaseMiddleware
{

    public static function check(Request $request)
    {

        if (!isset($_SESSION['user_id'])) {

            $response = new Response();
            $response->setStatusCode(401);
            $response->setData(['message' => 'Unauthorized']);

            return $response;
        }

        return true;
    }
}
