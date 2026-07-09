<?php

namespace App\Src\Services;

use App\Src\Core\Mailer;
use App\Src\Repositories\UserRepository;
use Exception;

class UserService

{

    private $repo;

    public function __construct(UserRepository $userRepository)
    {
        $this->repo = $userRepository;
    }

    public function getUsersList(?int $limit = null)
    {
        $result = $this->repo->list(null, $limit);

        return $result;
    }

    public function getUser(int $id)
    {
        $user = $this->repo->user($id);

        if (empty($user)) {
            return ['message' => 'Такого пользователя нет', 'code' => 404];
        }
        return ['user' => $user, 'code' => 200];
    }

    public function searchBy(string $row, mixed $value)
    {
        $user =  $this->repo->getUserBy($row, $value);

        if (empty($user)) {
            return ['message' => 'Нте такого пользователя', 'code' => 404];
        }
        return ['user' => $user, 'code' => 200];
    }

    public function regUser(array $userData)
    {
        $emailAccExists = $this->repo->getUserBy('email', $userData['email']);

        if (!empty($emailAccExists)) {
            throw new Exception('Пользователь с таким аккаунтом уже есть');
        }

        if (isset($userData['email']) && isset($userData['pass']) && isset($userData['user_name'])) {
            $userData['pass'] = password_hash($userData['pass'], PASSWORD_BCRYPT);
            $this->repo->create($userData);
            return 'Успешно';
        } else {
            throw new Exception('Неполный набор данных для регистрации');
        }
    }

    public function loginUser(array $userData)
    {

        if (isset($userData['email']) && isset($userData['pass'])) {

            $user = $this->repo->get($userData['email']);

            if (!$user) {
                throw new Exception('Пользователь не найден');
            }

            if (password_verify($userData['pass'], $user['pass'])) {
                $this->startSession($user);
                return 'Успешно';
            } else {
                throw new Exception('Неверный логин или пароль');
            }
        } else {
            throw new Exception('Неполный набор данных для авторизации');
        }
    }

    public function logoutUser()
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public function resetUserPass(string $email)
    {
        $mailer = Mailer::getInstance();
        $token = bin2hex(random_bytes(32));

        if ($this->repo->addToken($token, $email)) {
            $mailer->sendToken($email, $token);
        }
    }

    public function updateUserInfo(array $userData)
    {
        $userExists = $this->repo->getUserBy('email', $userData['email']);

        if (empty($userExists)) {
            throw new Exception('Нету такого пользователя');
        }
        $filteredData = [];

        foreach ($userData as $key => $value) {

            if ($value !== null && $value !== '') {
                $filteredData[$key] = $value;
            }
        }

        if (empty($filteredData)) {
            return false;
        }

        $updated = $this->repo->update($filteredData, $_SESSION['user_id']);

        if ($updated) {
            if (isset($filteredData['user_name'])) {
                $_SESSION['user_name'] = $filteredData['user_name'];
            }
            if (isset($filteredData['email'])) {
                $_SESSION['user_email'] = $filteredData['email'];
            }

            return 'Обновлен успешно';
        }

        return false;
    }


    private function startSession(array $data)
    {
        $_SESSION['user_id']   = $data['id'];
        $_SESSION['user_name'] = $data['user_name'];
        $_SESSION['user_email'] = $data['email'];
        $_SESSION['user_role'] = $data['user_role'];
    }
}
