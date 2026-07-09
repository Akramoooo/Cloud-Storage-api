<?php

namespace App\Src\Services;

use App\Src\Repositories\UserRepository;
use Exception;

class UserAdminService

{

    private $repo;

    public function __construct(UserRepository $userRepository)
    {
        $this->repo = $userRepository;
    }

    public function getUsersList(?int $limit = null)
    {
        $columns = ['id', 'user_name', 'email', 'user_role'];

        $result = $this->repo->list($columns, $limit);

        return $result;
    }

    public function getUser(int $id)
    {
        $user = $this->repo->user($id);

        if (empty($user)) {
            return ['message' => 'Нет такого пользователя', 'code' => 404];
        }

        return ['user' => $user, 'code' => 200];
    }


    public function updateUserInfo(array $userData, int $id)
    {
        $user = $this->repo->user($id);

        if (empty($user)) {
            return ['message' => 'Нет такого пользователя', 'code' => 404];
        }

        $filteredData = [];

        foreach ($userData as $key => $value) {

            if ($value !== null && $value !== '') {
                $filteredData[$key] = $value;
            }
        }


        $updated = $this->repo->update($filteredData, $id);

        if ($updated) {
            if (isset($filteredData['user_name'])) {
                $_SESSION['user_name'] = $filteredData['user_name'];
            }
            if (isset($filteredData['email'])) {
                $_SESSION['user_email'] = $filteredData['email'];
            }
            if (isset($filteredData['role'])) {
                $_SESSION['user_role'] = $filteredData['role'];
            }
        }

        return ['message' => 'Пользователь успешно обновлен', 'code' => 200];
    }

    public function deleteUser(int $id)
    {
        $user = $this->repo->user($id);

        if (empty($user)) {
            return ['message' => 'Нет такого пользователя', 'code' => 404];
        }

        $this->repo->delete($id);

        return ['message' => 'Пользователь успешно удален', 'code' => 200];
    }
}
