<?php

namespace App\Src\Repositories;

use App\Src\Core\Db;

class UserRepository extends Db
{
    public function list(?array $columns, ?int $limit)
    {
        return $this->findAll('users', $columns, $limit);
    }

    public function user(int $id)
    {
        $options = [
            'id' => $id
        ];

        $columns = [
            'user_name',
            'email',
            'user_role'
        ];

        return $this->find('users', $columns, $options, null, false);
    }

    public function create(array $data)
    {
        $this->createRow($data, 'users');
    }

    public function update(array $data, int $id)
    {

        return $this->updateRow('users', $data, ['id' => $id]);
    }

    public function delete(int $id)
    {
        return $this->deleteRow('users', ['id' => $id]);
    }

    public function getUserBy(string $row, mixed $value)
    {
        $searchItem = [$row => $value];
        $columns = ['user_name', 'email'];
        return $this->findBy('users', $columns, $searchItem);
    }

    public function get(string $email): ?array
    {

        $columns = [
            'id',
            'user_name',
            'email',
            'user_role',
            'pass'
        ];

        $result = $this->find('users', $columns,  ['email' => $email], 1);

        if (!empty($result)) {
            return $result[0];
        }

        return null;
    }

    public function addToken(string $token, string $email)
    {
        $data = [
            'token' => $token,
            'email' => $email
        ];

        return $this->createRow($data, 'password_resets');
    }
}
