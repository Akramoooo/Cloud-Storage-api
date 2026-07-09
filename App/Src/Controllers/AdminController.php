<?php

namespace App\Src\Controllers;

use App\Src\Core\App;
use App\Src\Core\Render;
use App\Src\Core\Request;
use App\Src\Core\Response;

class AdminController
{
    private $service;
    public function __construct()
    {
        $this->service = App::getInstance()->getService('UserAdminService');
    }


    public function users(Request $request)
    {
        $requestData = $request->getData();

        $limit = isset($requestData['limit']) ? (int)$requestData['limit'] : null;

        $users = $this->service->getUsersList($limit);

        $data = [
            'users' => $users
        ];

        $response = new Response();
        $response->setData($data);

        return $response;
    }

    public function user(Request $request)
    {
        $data = $request->getData();
        $id = $data['id'];

        $data = $this->service->getUser($id);

        $response = new Response();
        $response->setStatusCode($data['code']);

        unset($data['code']);

        $response->setData($data);

        return $response;
    }

    public function update(Request $request)
    {
        $userId = $request->getData()['id'];

        $data = $this->service->updateUserInfo($request->getData(), $userId);

        $response = new Response();
        $response->setStatusCode($data['code']);

        unset($data['code']);

        $response->setData($data);

        return $response;
    }

    public function delete(Request $request)
    {
        $userId = $request->getData()['id'];

        $data = $this->service->deleteUser($userId);

        $response = new Response();
        $response->setStatusCode($data['code']);

        unset($data['code']);

        $response->setData($data);

        return $response;
    }
}
