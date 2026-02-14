<?php

namespace MVC\Models;

use MVC\Core\Database;

/**
 * Base Model Class - Parent class for all models
 */
abstract class BaseModel
{
    protected Database $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find by ID
     */
    public function find(int $id): ?object
    {
        try {
            $query = $this->db->prepare(
                "SELECT * FROM {$this->db->table($this->table)} WHERE {$this->primaryKey} = %d",
                $id
            );
            return $this->db->getRow($query);
        } catch (\Exception $e) {
            \MVC\Core\Logger::getInstance()->error("Error finding record by ID: {$id}", ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Find all
     */
    public function all(?int $limit = null, int $offset = 0): array
    {
        try {
            $table = $this->db->table($this->table);

            // Sanitize limit and offset
            $limit = $limit ? absint($limit) : null;
            $offset = absint($offset);

            $query = "SELECT * FROM {$table}";

            if ($limit) {
                $query .= " LIMIT {$offset}, {$limit}";
            }

            return $this->db->getResults($query);
        } catch (\Exception $e) {
            \MVC\Core\Logger::getInstance()->error('Error fetching all records', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Find where with conditions
     */
    public function where(array $conditions): array
    {
        try {
            return $this->db->select($this->table, $conditions);
        } catch (\Exception $e) {
            \MVC\Core\Logger::getInstance()->error('Error executing where query', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Create a new record
     */
    public function create(array $data): int
    {
        try {
            return $this->db->insert($this->table, $data);
        } catch (\Exception $e) {
            \MVC\Core\Logger::getInstance()->error('Error creating record', ['error' => $e->getMessage()]);
            return 0;
        }
    }

    /**
     * Update a record
     */
    public function update(int $id, array $data): int
    {
        try {
            return $this->db->update(
                $this->table,
                $data,
                [$this->primaryKey => $id]
            );
        } catch (\Exception $e) {
            \MVC\Core\Logger::getInstance()->error("Error updating record with ID: {$id}", ['error' => $e->getMessage()]);
            return 0;
        }
    }

    /**
     * Delete a record
     */
    public function delete(int $id): int
    {
        try {
            return $this->db->delete(
                $this->table,
                [$this->primaryKey => $id]
            );
        } catch (\Exception $e) {
            \MVC\Core\Logger::getInstance()->error("Error deleting record with ID: {$id}", ['error' => $e->getMessage()]);
            return 0;
        }
    }

    /**
     * Count records
     */
    public function count(array $where = []): int
    {
        try {
            $table = $this->db->table($this->table);

            if (empty($where)) {
                return (int) $this->db->getVar("SELECT COUNT(*) FROM {$table}");
            }

            $conditions = [];
            $values = [];

            foreach ($where as $key => $value) {
                // Sanitize column names
                $key = \MVC\Core\Security::sanitizeColumnName($key);
                $conditions[] = "{$key} = %s";
                $values[] = $value;
            }

            $where_clause = implode(' AND ', $conditions);
            $query = $this->db->prepare(
                "SELECT COUNT(*) FROM {$table} WHERE {$where_clause}",
                $values
            );

            return (int) $this->db->getVar($query);
        } catch (\Exception $e) {
            \MVC\Core\Logger::getInstance()->error('Error counting records', ['error' => $e->getMessage()]);
            return 0;
        }
    }
}
