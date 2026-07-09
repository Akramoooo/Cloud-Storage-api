<?php

return [
    [
        'path' => '/users/list',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\UserController', 'users'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/users/get/{id}',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\UserController', 'user'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/user/search/{email}',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\UserController', 'search'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/users/update',
        'method' => 'PUT',
        'controller' => ['App\Src\Controllers\UserController', 'update'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/logout',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\UserController', 'logout'],
    ],
    [
        'path' => '/reset_password/{email}',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\UserController', 'reset_password'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],

    // РЕГИСТРАЦИЯ И АВТОРИЗАЦИЯ
    [
        'path' => '/register',
        'method' => 'POST',
        'controller' => ['App\Src\Controllers\UserController', 'register']
    ],
    [
        'path' => '/login',
        'method' => 'POST',
        'controller' => ['App\Src\Controllers\UserController', 'login']
    ],

    // ДЛЯ АДМИНА
    [
        'path' => '/admin/users/list',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\AdminController', 'users'],
        'middleware' => \App\Src\Middlewares\AdminMiddleware::class
    ],
    [
        'path' => '/admin/users/get/{id}',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\AdminController', 'user'],
        'middleware' => \App\Src\Middlewares\AdminMiddleware::class
    ],
    [
        'path' => '/admin/users/delete/{id}',
        'method' => 'DELETE',
        'controller' => ['App\Src\Controllers\AdminController', 'delete'],
        'middleware' => \App\Src\Middlewares\AdminMiddleware::class
    ],
    [
        'path' => '/admin/users/update/{id}',
        'method' => 'PUT',
        'controller' => ['App\Src\Controllers\AdminController', 'update'],
        'middleware' => \App\Src\Middlewares\AdminMiddleware::class
    ],

    // ФАЙЛЫ 
    [
        'path' => '/files/list',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\FileController', 'list'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/files/get/{id}',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\FileController', 'file'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/files/add',
        'method' => 'POST',
        'controller' => ['App\Src\Controllers\FileController', 'add'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/files/rename',
        'method' => 'PUT',
        'controller' => ['App\Src\Controllers\FileController', 'rename'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/files/remove/{id}',
        'method' => 'DELETE',
        'controller' => ['App\Src\Controllers\FileController', 'delete'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],

    // ПОДЕЛИТЬСЯ ФАЙЛАМИ 
    [
        'path' => '/files/share/{id}',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\FileController', 'shareList'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/files/share/{id}/{user_id}',
        'method' => 'PUT',
        'controller' => ['App\Src\Controllers\FileController', 'share'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/files/share/{id}/{user_id}',
        'method' => 'DELETE',
        'controller' => ['App\Src\Controllers\FileController', 'removeShare'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],

    // ДИРЕКТОРИИ 
    [
        'path' => '/directories/add',
        'method' => 'POST',
        'controller' => ['App\Src\Controllers\DirectoryController', 'add'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/directories/rename',
        'method' => 'PUT',
        'controller' => ['App\Src\Controllers\DirectoryController', 'rename'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/directories/get/{id}',
        'method' => 'GET',
        'controller' => ['App\Src\Controllers\DirectoryController', 'directory'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
    [
        'path' => '/directories/delete/{id}',
        'method' => 'DELETE',
        'controller' => ['App\Src\Controllers\DirectoryController', 'delete'],
        'middleware' => \App\Src\Middlewares\UserMiddleware::class
    ],
];
