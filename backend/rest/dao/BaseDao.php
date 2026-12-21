<?php

require_once __DIR__ . '/../../config/Database.php';

abstract class BaseDao
{
    protected PDO $connection;
    protected string $table;
    protected array $writable_fields;

    public function __construct(string $table, array $writable_fields, ?PDO $connection = null)
    {
        foreach (array_merge([$table], $writable_fields) as $identifier) {
            if (!preg_match('/^[a-z_]+$/D', $identifier)) {
                throw new InvalidArgumentException('Invalid database identifier.');
            }
        }
        $this->table = $table;
        $this->writable_fields = $writable_fields;
        $this->connection = $connection ?? Database::connect();
    }

    protected function query(string $sql, array $params = []): array
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    protected function query_unique(string $sql, array $params = []): ?array
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement->fetch() ?: null;
    }

    protected function execute(string $sql, array $params = []): int
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement->rowCount();
    }

    protected function validate_data(array $data): void
    {
        if (empty($data)) {
            throw new InvalidArgumentException('At least one field is required.');
        }
        if (array_diff(array_keys($data), $this->writable_fields)) {
            throw new InvalidArgumentException('Data contains fields that cannot be changed.');
        }
    }

    public function get_all(int $limit = 100, int $offset = 0): array
    {
        if ($limit < 1 || $limit > 100 || $offset < 0) {
            throw new InvalidArgumentException('Invalid pagination.');
        }
        $statement = $this->connection->prepare(
            "SELECT * FROM `{$this->table}` ORDER BY id LIMIT :limit OFFSET :offset"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function count_all(): int
    {
        $row = $this->query_unique("SELECT COUNT(*) AS total FROM `{$this->table}`");
        return (int) $row['total'];
    }

    public function get_by_id(int $id): ?array
    {
        return $this->query_unique(
            "SELECT * FROM `{$this->table}` WHERE id = :id",
            ['id' => $id]
        );
    }

    public function find_by(string $field, mixed $value): array
    {
        if (!in_array($field, array_merge(['id'], $this->writable_fields), true)) {
            throw new InvalidArgumentException('Unknown search field.');
        }
        return $this->query(
            "SELECT * FROM `{$this->table}` WHERE `{$field}` = :value ORDER BY id",
            ['value' => $value]
        );
    }

    public function count_by(string $field, mixed $value): int
    {
        if (!in_array($field, array_merge(['id'], $this->writable_fields), true)) {
            throw new InvalidArgumentException('Unknown count field.');
        }
        $row = $this->query_unique(
            "SELECT COUNT(*) AS total FROM `{$this->table}` WHERE `{$field}` = :value",
            ['value' => $value]
        );
        return (int) $row['total'];
    }

    public function add(array $data): array
    {
        $this->validate_data($data);
        $columns = array_map(static fn($field) => "`{$field}`", array_keys($data));
        $placeholders = array_map(static fn($field) => ":{$field}", array_keys($data));
        $sql = "INSERT INTO `{$this->table}` (" . implode(', ', $columns) . ')'
            . ' VALUES (' . implode(', ', $placeholders) . ')';
        $this->execute($sql, $data);
        return $this->get_by_id((int) $this->connection->lastInsertId());
    }

    public function update(array $data, int $id): bool
    {
        $this->validate_data($data);
        $assignments = [];
        foreach (array_keys($data) as $field) {
            $assignments[] = "`{$field}` = :{$field}";
        }
        $data['record_id'] = $id;
        $sql = "UPDATE `{$this->table}` SET " . implode(', ', $assignments)
            . ' WHERE id = :record_id';
        return $this->execute($sql, $data) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            "DELETE FROM `{$this->table}` WHERE id = :id",
            ['id' => $id]
        ) > 0;
    }

    public function transaction(callable $operation): mixed
    {
        $this->connection->beginTransaction();
        try {
            $result = $operation();
            $this->connection->commit();
            return $result;
        } catch (Throwable $error) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $error;
        }
    }
}
