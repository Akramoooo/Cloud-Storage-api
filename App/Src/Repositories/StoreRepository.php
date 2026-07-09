<?php

namespace App\Src\Repositories;

use App\Src\Core\Db;
use PDO;

class StoreRepository extends Db
{
    public function getFiles(int $userId)
    {
        $columns = ['id', 'path_in_os', 'extension', 'original_name', 'folder_id', 'user_id', 'size', 'created_at', 'updated_at'];
        $options = [
            'folder_id' => null,
            'user_id' => $userId
        ];

        return $this->find('files', $columns,  $options);
    }

    public function getFile(int $fileId, int $userId)
    {
        $columns = ['id', 'path_in_os', 'extension', 'original_name', 'folder_id', 'user_id', 'size', 'created_at', 'updated_at'];
        $options = [
            'user_id' => $userId,
            'id' => $fileId,
        ];

        return $this->find('files', $columns,  $options, null, false);
    }

    public function renameFile(int $userId, int $fileId, string $newName)
    {
        $updatedData = [
            'original_name' => $newName
        ];
        $this->updateRow(
            'files',
            $updatedData,
            ['id' => $fileId, 'user_id' => $userId]
        );
    }

    public function removeFile(int $userId, int $fileId)
    {
        $options = [
            'user_id' => $userId,
            'id' => $fileId
        ];

        return $this->deleteRow('files', $options);
    }

    public function renameDir(int $userId, int $folderId, string $newName)
    {
        $updatedData = [
            'folder_name' => $newName
        ];

        $this->updateRow(
            'folders',
            $updatedData,
            ['id' => $folderId, 'user_id' => $userId]
        );
    }

    public function getDir(int $userId, int $folderId): ?array
    {
        $folderResult = $this->find(
            'folders',
            ['id', 'folder_name', 'folder_id', 'created_at', 'updated_at'],
            ['id' => $folderId, 'user_id' => $userId],
            1
        );

        if (empty($folderResult)) {
            return null;
        }

        $currentFolder = isset($folderResult[0]) ? $folderResult[0] : $folderResult;

        $subFolders = $this->find(
            'folders',
            ['id', 'folder_name', 'created_at'],
            ['folder_id' => $folderId, 'user_id' => $userId]
        );

        $files = $this->find(
            'files',
            ['id', 'extension', 'original_name', 'size', 'created_at'],
            ['folder_id' => $folderId, 'user_id' => $userId]
        );

        return [
            'folder_info' => $currentFolder,
            'subfolders'  => $subFolders,
            'files'       => $files
        ];
    }

    public function removeDir(int $userId, int $folderId)
    {
        $options = [
            'user_id' => $userId,
            'id' => $folderId
        ];

        return $this->deleteRow('folders', $options);
    }

    public function getFileShares(int $fileId)
    {
        $sql = "SELECT u.id, u.user_name, u.email 
            FROM file_shares fs
            JOIN users u ON fs.user_id = u.id
            WHERE fs.file_id = :file_id";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['file_id' => $fileId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function share(int $fileId, int $userId)
    {
        $data = [
            'user_id' => $userId,
            'file_id' => $fileId
        ];

        $this->createRow($data, 'file_shares');
    }

    public function removeShare(int $fileId, int $userId)
    {
        $data = [
            'user_id' => $userId,
            'file_id' => $fileId
        ];

        $this->deleteRow('file_shares', $data);
    }
}
