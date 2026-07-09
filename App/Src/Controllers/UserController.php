<?php

namespace App\Src\Controllers;

use App\Src\Core\App;
use App\Src\Core\Request;
use App\Src\Core\Response;

class UserController
{
    private $service;
    public function __construct()
    {
        $this->service = App::getInstance()->getService('UserService');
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

    public function search(Request $request)
    {
        $email = $request->getData()['email'] ?? '';
        $result = $this->service->searchBy('email', $email);

        $response = new Response();
        $response->setStatusCode($result['code']);

        unset($result['code']);

        $response->setData($result);
        return $response;
    }

    public function update(Request $request)
    {
        $res = $this->service->updateUserInfo($request->getData());

        $response = new Response();

        $response->setData(['message' => $res]);

        return $response;
    }

    public function login(Request $request)
    {
        $data = $request->getData();

        if ($res = $this->service->loginUser($data)) {
            $response = new Response();
            $response->setData(['message' => $res]);

            return $response;
        };
    }
    public function register(Request $request)
    {
        $userData = $request->getData();

        if ($res = $this->service->regUser($userData)) {
            $response = new Response();
            $response->setData(['message' => $res]);

            return $response;
        };
    }

    public function logout()
    {
        $this->service->logoutUser();
    }

    public function reset_password(Request $request)
    {
        $email = $request->getData()['email'];

        $this->service->resetUserPass($email);
    }
}
