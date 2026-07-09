<?php

namespace App\Src\Middlewares;

use App\Src\Core\Request;

abstract class BaseMiddleware
{
    abstract public static function check(Request $request);
}
