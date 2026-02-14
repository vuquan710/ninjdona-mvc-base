<?php

namespace MVC\Core;

/**
 * Database Class - Wrapper for WordPress $wpdb with exception handling
 * Note: wpdb is a WordPress global class only available at runtime
 */
class Database
{
    private static ?self $instance = null;
    /** @var object|null WordPress wpdb instance */
    private ?object $wpdb = null;

    private function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get WordPress database object
     * @return object
     */
    public function getWpdb(): object
    {
        return $this->wpdb;
    }

    /**
     * Get table name with prefix
     */
    public function table(string $table): string
    {
        return $this->wpdb->prefix . $table;
    }

    /**
     * Select query with error handling
     */
    public function select(string $table, array $where = [], string $columns = '*'): array
    {
        try {
            $table = $this->table($table);
            $columns = Security::sanitizeColumnName($columns);

            if (empty($where)) {
                $results = $this->wpdb->get_results("SELECT {$columns} FROM {$table}");
            } else {
                $conditions = [];
                $values = [];

                foreach ($where as $key => $value) {
                    $key = Security::sanitizeColumnName($key);
                    $conditions[] = "{$key} = %s";
                    $values[] = $value;
                }

                $where_clause = implode(' AND ', $conditions);
                $query = $this->wpdb->prepare(
                    "SELECT {$columns} FROM {$table} WHERE {$where_clause}",
                    $values
                );
                $results = $this->wpdb->get_results($query);
            }

            if ($this->wpdb->last_error) {
                throw new \Exception('Database error: ' . $this->wpdb->last_error);
            }

            return is_array($results) ? $results : [];
        } catch (\Exception $e) {
            Logger::getInstance()->error('Database select error', [
                'table' => $table,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Insert query with error handling
     */
    public function insert(string $table, array $data): int
    {
        try {
            $table = $this->table($table);
            $result = $this->wpdb->insert($table, $data);

            if ($result === false) {
                throw new \Exception('Insert failed: ' . $this->wpdb->last_error);
            }

            return (int) $this->wpdb->insert_id;
        } catch (\Exception $e) {
            Logger::getInstance()->error('Database insert error', [
                'table' => $table,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Update query with error handling
     */
    public function update(string $table, array $data, array $where): int
    {
        try {
            $table = $this->table($table);
            $result = $this->wpdb->update($table, $data, $where);

            if ($result === false) {
                throw new \Exception('Update failed: ' . $this->wpdb->last_error);
            }

            return (int) $result;
        } catch (\Exception $e) {
            Logger::getInstance()->error('Database update error', [
                'table' => $table,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Delete query with error handling
     */
    public function delete(string $table, array $where): int
    {
        try {
            $table = $this->table($table);
            $result = $this->wpdb->delete($table, $where);

            if ($result === false) {
                throw new \Exception('Delete failed: ' . $this->wpdb->last_error);
            }

            return (int) $result;
        } catch (\Exception $e) {
            Logger::getInstance()->error('Database delete error', [
                'table' => $table,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Raw query with error handling
     */
    public function query(string $sql): int
    {
        try {
            $result = $this->wpdb->query($sql);

            if ($result === false) {
                throw new \Exception('Query failed: ' . $this->wpdb->last_error);
            }

            return (int) $result;
        } catch (\Exception $e) {
            Logger::getInstance()->error('Database query error', [
                'sql' => substr($sql, 0, 100),
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get results with error handling
     */
    public function getResults(string $sql): array
    {
        try {
            $results = $this->wpdb->get_results($sql);

            if ($this->wpdb->last_error) {
                throw new \Exception('Get results error: ' . $this->wpdb->last_error);
            }

            return is_array($results) ? $results : [];
        } catch (\Exception $e) {
            Logger::getInstance()->error('Database get results error', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get single row
     */
    public function getRow(string $sql): ?object
    {
        try {
            $result = $this->wpdb->get_row($sql);

            if ($this->wpdb->last_error) {
                throw new \Exception('Get row error: ' . $this->wpdb->last_error);
            }

            return $result;
        } catch (\Exception $e) {
            Logger::getInstance()->error('Database get row error', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get single variable
     */
    public function getVar(string $sql): mixed
    {
        try {
            $result = $this->wpdb->get_var($sql);

            if ($this->wpdb->last_error) {
                throw new \Exception('Get var error: ' . $this->wpdb->last_error);
            }

            return $result;
        } catch (\Exception $e) {
            Logger::getInstance()->error('Database get var error', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Prepare query
     */
    public function prepare(string $query, ...$args): string
    {
        return $this->wpdb->prepare($query, ...$args);
    }

    /**
     * Get last error
     */
    public function getLastError(): string
    {
        return $this->wpdb->last_error ?? '';
    }

    /**
     * Get last insert ID
     */
    public function getInsertId(): int
    {
        return (int) $this->wpdb->insert_id;
    }
}
