<?php
require_once __DIR__ . '/BaseDao.php';
class SubjectDao extends BaseDao
{
    public function __construct(?PDO $connection = null)
    {
        parent::__construct('subjects', ['name', 'description'], $connection);
    }
    public function get_by_name(string $name): ?array
    {
        return $this->query_unique('SELECT * FROM subjects WHERE name = :name', ['name' => $name]);
    }
}
