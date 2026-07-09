<?php

namespace App\Src\Services;

use App\Src\Repositories\StoreRepository;
use Exception;

class StoreService
{
    private $repo;

    public function __construct(StoreRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getFilesList()
    {
        $userId = $_SESSION['user_id'];
        $files = $this->repo->getFiles($userId);

        return ['files' => $files, 'code' => 200];
    }

    public function getFile(int $fileId)
    {
        $userId = $_SESSION['user_id'];
        $file = $this->repo->getFile($fileId, $userId);

        if (empty($file)) {
            return ['message' => 'Нету файла под таким id', 'code' => 404];
        }

        return ['file' => $file, 'code' => 200];
    }

    public function addFile(array $data)
    {
        $userId = $_SESSION['user_id'];

        if (empty($data['file']['name'])) {
            return ['message' => 'Файл не был передан', 'code' => 400];
        }

        $originalName = $data['file']['name'];
        $tmpName = $data['file']['tmp_name'];
        $fileSize = $data['file']['size'];

        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $filenameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
        $fileKey = bin2hex(random_bytes(32));

        $this->initUploadFolder();

        $destination = __DIR__ . '/../../../uploads/' . $fileKey;

        if (!move_uploaded_file($tmpName, $destination)) {
            return ['message' => 'Не удалось физически сохранить файл на сервере', 'code' => 500];
        }

        $fileData = [
            'path_in_os' => $fileKey,
            'extension' => $extension,
            'original_name' => $filenameWithoutExt,
            'user_id' => $userId,
            'size' => $fileSize,
            'folder_id' => null
        ];

        if (!empty($data['folder_id'])) {
            $fileData['folder_id'] = (int)$data['folder_id'];
        }

        $this->repo->createRow($fileData, 'files');

        return ['message' => 'Файл создан', 'code' => 201];
    }

    public function renameFile(array $data)
    {
        $newName = $data['name'] ?? null;
        $fileId = $data['file_id'] ?? null;
        $userId = $_SESSION['user_id'];

        if (!$newName || !$fileId) {
            return ['message' => 'Не переданы обязательные параметры', 'code' => 400];
        }

        $options = [
            'user_id' => $userId,
            'id' => $fileId
        ];
        $fileIsOwnUser = $this->repo->find('files', ['id'], $options);

        if (empty($fileIsOwnUser)) {
            return ['message' => 'Нету такого файла', 'code' => 404];
        }

        $this->repo->renameFile($userId, $fileId, $newName);

        return ['message' => 'Успешно', 'code' => 200];
    }

    public function removeFile(int $fileId)
    {
        $userId = $_SESSION['user_id'];
        $fileResult = $this->repo->find('files', null, ['id' => $fileId, 'user_id' => $userId], 1);

        if (empty($fileResult)) {
            return ['message' => 'Нету такого файла', 'code' => 404];
        }

        $file = isset($fileResult[0]) ? $fileResult[0] : $fileResult;

        $filePath = __DIR__ . '/../../../uploads/' . $file['path_in_os'];

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $this->repo->removeFile($userId, $fileId);

        return ['message' => 'Файл успешно удален', 'code' => 200];
    }

    public function addDir(array $data)
    {
        $userId = $_SESSION['user_id'];
        $parentFolderId = $data['parent_folder_id'] ?? null;
        $folderName = $data['folder_name'] ?? null;

        if (!$folderName) {
            return ['message' => 'Имя папки не может быть пустым', 'code' => 400];
        }

        if (!is_null($parentFolderId)) {
            $folderId = (int)$parentFolderId;
            $folder = $this->repo->find('folders', ['id'], ['id' => $folderId, 'user_id' => $userId], 1);

            if (empty($folder)) {
                return ['message' => 'Нету такой родительской папки в вашем каталоге', 'code' => 404];
            }
        }

        $fileData = [
            'folder_id'   => $parentFolderId,
            'folder_name' => $folderName,
            'user_id'     => $userId
        ];

        $this->repo->createRow($fileData, 'folders');

        return ['message' => 'Папка создана', 'code' => 201];
    }

    public function renameDir(array $data)
    {
        $newName = $data['name'] ?? null;
        $folderId = $data['folder_id'] ?? null;
        $userId = $_SESSION['user_id'];

        if (!$newName || !$folderId) {
            return ['message' => 'Не переданы обязательные параметры', 'code' => 400];
        }

        $options = [
            'user_id' => $userId,
            'id' => $folderId
        ];

        $dirIsOwnUser = $this->repo->find('folders', ['id'], $options);

        if (empty($dirIsOwnUser)) {
            return ['message' => 'Нету такой папки', 'code' => 404];
        }

        $this->repo->renameDir($userId, $folderId, $newName);

        return ['message' => 'Папка изменена успешно', 'code' => 200];
    }

    public function getDir(array $data)
    {
        $userId = $_SESSION['user_id'];
        $folderId = isset($data['id']) ? (int)$data['id'] : null;

        if (!$folderId) {
            return ['message' => 'ID папки не указан', 'code' => 400];
        }

        $directoryContent = $this->repo->getDir($userId, $folderId);

        if (is_null($directoryContent)) {
            return ['message' => 'Папка не найдена в вашем каталоге', 'code' => 404];
        }

        return ['message' => 'Папка получена', 'data' => $directoryContent, 'code' => 200];
    }

    public function removeDir(int $folderId)
    {
        $userId = $_SESSION['user_id'];
        $folderResult = $this->repo->find('folders', null, ['id' => $folderId, 'user_id' => $userId], 1);

        if (empty($folderResult)) {
            return ['message' => 'Нету такой папки', 'code' => 404];
        }

        $this->repo->removeDir($userId, $folderId);

        return ['message' => 'Папка была успешно удалена', 'code' => 200];
    }


    public function getSharedFilesList(int $fileId)
    {
        if (!$fileId) {
            return ['message' => 'Не указан ID файла', 'code' => 400];
        }

        $userId = $_SESSION['user_id'];
        $file = $this->repo->getFile($fileId, $userId);

        if (empty($file)) {
            return ['message' => 'Файл не найден в вашем каталоге', 'code' => 404];
        }

        $shares = $this->repo->getFileShares($fileId);
        return ['shares' => $shares, 'code' => 200];
    }

    public function shareToUser(int $fileId, int $targetUserId)
    {
        if (!$fileId || !$targetUserId) {
            return ['message' => 'Не указан ID файла или ID пользователя', 'code' => 400];
        }

        $currentUserId = $_SESSION['user_id'];
        $file = $this->repo->getFile($fileId, $currentUserId);

        if (empty($file)) {
            return ['message' => 'У вас нет прав для шеринга этого файла', 'code' => 403];
        }

        $this->repo->share($fileId, $targetUserId);

        return ['message' => 'Доступ успешно предоставлен', 'code' => 200];
    }

    public function removeShareToUser(int $fileId, int $targetUserId)
    {
        if (!$fileId || !$targetUserId) {
            return ['message' => 'Не указан ID файла или ID пользователя', 'code' => 400];
        }

        $currentUserId = $_SESSION['user_id'];
        $file = $this->repo->getFile($fileId, $currentUserId);

        if (empty($file)) {
            return ['message' => 'У вас нет прав для редактирования прав этого файла', 'code' => 403];
        }

        $this->repo->removeShare($fileId, $targetUserId);

        return ['message' => 'Доступ успешно закрыт', 'code' => 200];
    }

    private function initUploadFolder(): void
    {
        $uploadsFolder = __DIR__ . '/../../../uploads';

        if (!is_dir($uploadsFolder)) {
            mkdir($uploadsFolder, 0777, true);
        }
    }
}
