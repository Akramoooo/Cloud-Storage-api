<?php

namespace App\Src\Core;

use Exception;
use PDO;

class Db
{
    private static $instance = null;

    private $connection = null;

    public function __construct()
    {
        $this->connection = new PDO('mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4', getenv('DB_USER'), getenv('DB_PASS'));
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }

    public function createRow(array $data, string $table)
    {
        $keys = implode(',', array_keys($data));
        $values = implode(',', array_map(fn($key) => ':' . $key, array_keys($data)));

        $sql = "INSERT INTO $table ($keys) VALUES ($values)";

        return $this->startTransaction($sql, $data);
    }

    public function updateRow(string $table, array $data, array $whereOptions)
    {
        if (empty($data)) {
            throw new Exception('Данные для обновления не переданы');
        }
        if (empty($whereOptions)) {
            throw new Exception('Условия для обновления не переданы!');
        }

        $bindParams = [];
        $setParts = [];

        foreach ($data as $key => $value) {

            $setParts[] = "`$key` = :set_$key";
            $bindParams[":set_$key"] = $value;
        }

        $setString = implode(', ', $setParts);
        $whereParts = [];

        foreach ($whereOptions as $key => $value) {
            $whereParts[] = "`$key` = :where_$key";
            $bindParams[":where_$key"] = $value;
        }
        $whereString = implode(' AND ', $whereParts);

        $sql = "UPDATE `$table` SET $setString WHERE $whereString";

        return $this->startTransaction($sql, $bindParams);
    }

    public function deleteRow(string $table, array $whereOptions)
    {
        if (empty($whereOptions)) {
            throw new Exception('Условия для удаления не переданы!');
        }

        $whereParts = [];
        $bindParams = [];

        foreach ($whereOptions as $key => $value) {
            $whereParts[] = "`$key` = :$key";
            $bindParams[":$key"] = $value;
        }

        $whereString = implode(' AND ', $whereParts);

        $sql = "DELETE FROM `$table` WHERE $whereString";

        return $this->startTransaction($sql, $bindParams);
    }

    private function startTransaction(string $sqlRequest, array $params)
    {
        $this->connection->beginTransaction();

        try {
            $stmt = $this->connection->prepare($sqlRequest);


            $stmt->execute($params);

            $this->connection->commit();

            return true;
        } catch (\Throwable $th) {
            $this->connection->rollBack();
            throw $th;
        }
    }

    public function findOneBy() {}

    public function findBy(string $table, ?array $columns, array $searchItem)
    {

        $selectColumns = is_null($columns) ? '*' : implode(',', $columns);
        $sql = "SELECT $selectColumns FROM $table";

        $searchColumn = array_key_first($searchItem);
        $searchValue = $searchItem[$searchColumn];

        $sql .= " WHERE $searchColumn LIKE :search";

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'search' => '%' . $searchValue . '%'
        ]);


        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public  function findAll(string $table, ?array $columns, ?int $limit = null): array
    {
        $sql = "SELECT user_name, email FROM $table";

        if (!is_null($columns)) {
            $columns = implode(',', $columns);
            $sql = "SELECT $columns FROM $table";
        }

        if (!is_null($limit)) {
            $sql .= ' LIMIT ' . (int)$limit;
        }

        $stmt = $this->connection->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(string $table, ?array $columns = null, array $options = [], ?int $limit = null, bool $assoc = true)
    {
        $selectColumns = is_null($columns) ? '*' : implode(',', $columns);
        $sql = "SELECT $selectColumns FROM `$table`";

        $bindOptions = [];

        if (!empty($options)) {
            $sqlOptions = [];
            foreach ($options as $column => $value) {
                $sqlOptions[] = "`$column` = :$column";
                $bindOptions[":$column"] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $sqlOptions);
        }
        if (!is_null($limit)) {
            $sql .= ' LIMIT ' . (int)$limit;
        }

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($bindOptions);


        if ($assoc) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
