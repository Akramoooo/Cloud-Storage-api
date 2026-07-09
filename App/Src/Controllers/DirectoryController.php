<?php

namespace App\Src\Controllers;

use App\Src\Core\App;
use App\Src\Core\Request;
use App\Src\Core\Response;

class DirectoryController
{
    private $service;

    public function __construct()
    {
        $this->service = App::getInstance()->getService('StoreService');
    }

    public function add(Request $request)
    {
        $requestData = $request->getData();

        $data = $this->service->addDir($requestData);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function rename(Request $request)
    {
        $requestData = $request->getData();

        $data = $this->service->renameDir($requestData);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function directory(Request $request)
    {
        $requestData = $request->getData();

        $data = $this->service->getDir($requestData);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function delete(Request $request)
    {
        $folderId = (int)($request->getData()['id'] ?? 0);

        $data = $this->service->removeDir($folderId);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }
}
