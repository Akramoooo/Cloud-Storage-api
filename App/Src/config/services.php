<?php

return [
    'UserService' => [
        'path' => 'App\Src\Services\\',
        'dependencies' => ['UserRepository']
    ],
    'UserRepository' => [
        'path' => 'App\Src\Repositories\\',
        'dependencies' => []
    ],
    'UserAdminService' => [
        'path' => 'App\Src\Services\\',
        'dependencies' => ['UserRepository']
    ],
    'StoreRepository' => [
        'path' => 'App\Src\Repositories\\',
        'dependencies' => []
    ],
    'StoreService' => [
        'path' => 'App\Src\Services\\',
        'dependencies' => ['StoreRepository']
    ],
];
