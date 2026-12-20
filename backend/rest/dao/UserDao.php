<?php

require_once __DIR__ . '/BaseDao.php';

class UserDao extends BaseDao
{
    public function __construct(?PDO $connection = null)
    {
        parent::__construct(
            'users',
            ['full_name', 'email', 'password_hash', 'role'],
            $connection
        );
    }

    // Public-facing reads omit password_hash. Authentication uses get_by_email().
    public function get_all(int $limit = 100, int $offset = 0): array
    {
        if ($limit < 1 || $limit > 100 || $offset < 0) {
            throw new InvalidArgumentException('Invalid pagination.');
        }
        $statement = $this->connection->prepare(
            'SELECT id, full_name, email, role, created_at, updated_at FROM users ORDER BY id LIMIT :limit OFFSET :offset'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function get_by_id(int $id): ?array
    {
        return $this->query_unique(
            'SELECT id, full_name, email, role, created_at, updated_at FROM users WHERE id = :id',
            ['id' => $id]
        );
    }

    public function get_by_email(string $email): ?array
    {
        return $this->query_unique(
            'SELECT * FROM users WHERE email = :email',
            ['email' => $email]
        );
    }

    public function add(array $data): array
    {
        return parent::add($data);
    }
}
