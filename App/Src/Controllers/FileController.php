<?php

namespace App\Src\Controllers;

use App\Src\Core\App;
use App\Src\Core\Request;
use App\Src\Core\Response;
use App\Src\Services\StoreService;

class FileController
{
    private $service;

    public function __construct()
    {
        $this->service = App::getInstance()->getService('StoreService');
    }

    public function list()
    {
        $data = $this->service->getFilesList();

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function file(Request $request)
    {
        $fileId = (int)($request->getData()['id'] ?? 0);

        $data = $this->service->getFile($fileId);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function add(Request $request)
    {
        $requestData = $request->getData() ?? [];

        if (!empty($_FILES['file'])) {
            $requestData['file'] = $_FILES['file'];
        }

        $data = $this->service->addFile($requestData);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }


    public function rename(Request $request)
    {
        $requestData = $request->getData();

        $data = $this->service->renameFile($requestData);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function delete(Request $request)
    {
        $fileId = (int)($request->getData()['id'] ?? 0);

        $data = $this->service->removeFile($fileId);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function shareList(Request $request)
    {
        $fileId = (int)($request->getData()['id'] ?? 0);

        $data = $this->service->getSharedFilesList($fileId);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function share(Request $request)
    {
        $requestData = $request->getData();
        $fileId = (int)($requestData['id'] ?? 0);
        $userId = (int)($requestData['user_id'] ?? 0);

        $data = $this->service->shareToUser($fileId, $userId);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

    public function removeShare(Request $request)
    {
        $requestData = $request->getData();
        $fileId = (int)($requestData['id'] ?? 0);
        $userId = (int)($requestData['user_id'] ?? 0);

        $data = $this->service->removeShareToUser($fileId, $userId);

        $response = new Response();
        $response->setStatusCode($data['code']);
        unset($data['code']);

        $response->setData($data);
        return $response;
    }

}
