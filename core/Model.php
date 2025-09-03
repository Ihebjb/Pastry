<?php

namespace Core;

abstract class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetch($sql, [$id]);
    }

    public function findBy(string $field, $value): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = ?";
        return $this->db->fetch($sql, [$value]);
    }

    public function findAll(array $conditions = [], array $orderBy = [], int $limit = null, int $offset = null): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                // Support operators like ">= 0", "< 10", "!= x"
                if (is_string($value) && preg_match('/^(>=|<=|<>|!=|=|>|<)\s*(.+)$/', trim($value), $m)) {
                    $op = $m[1] === '!=' ? '<>' : $m[1];
                    $val = $m[2];
                    $whereClauses[] = "{$field} {$op} ?";
                    $params[] = $val;
                } elseif (is_array($value) && !empty($value)) {
                    $inPlaceholders = implode(', ', array_fill(0, count($value), '?'));
                    $whereClauses[] = "{$field} IN ({$inPlaceholders})";
                    $params = array_merge($params, array_values($value));
                } else {
                    $whereClauses[] = "{$field} = ?";
                    $params[] = $value;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        if (!empty($orderBy)) {
            $orderClauses = [];
            foreach ($orderBy as $field => $direction) {
                $orderClauses[] = "{$field} {$direction}";
            }
            $sql .= " ORDER BY " . implode(', ', $orderClauses);
        }

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
            
            if ($offset) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function create(array $data): int
    {
        $fillableData = array_intersect_key($data, array_flip($this->fillable));
        
        if (empty($fillableData)) {
            throw new \Exception('No fillable fields provided');
        }

        $fields = array_keys($fillableData);
        $placeholders = array_fill(0, count($fields), '?');
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
        
        $this->db->query($sql, array_values($fillableData));
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fillableData = array_intersect_key($data, array_flip($this->fillable));
        
        if (empty($fillableData)) {
            throw new \Exception('No fillable fields provided');
        }

        $setClauses = [];
        $params = [];
        
        foreach ($fillableData as $field => $value) {
            $setClauses[] = "{$field} = ?";
            $params[] = $value;
        }
        
        $params[] = $id;
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $setClauses) . " WHERE {$this->primaryKey} = ?";
        
        $stmt = $this->db->query($sql, $params);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->query($sql, [$id]);
        return $stmt->rowCount() > 0;
    }

    public function count(array $conditions = []): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                if (is_string($value) && preg_match('/^(>=|<=|<>|!=|=|>|<)\s*(.+)$/', trim($value), $m)) {
                    $op = $m[1] === '!=' ? '<>' : $m[1];
                    $val = $m[2];
                    $whereClauses[] = "{$field} {$op} ?";
                    $params[] = $val;
                } elseif (is_array($value) && !empty($value)) {
                    $inPlaceholders = implode(', ', array_fill(0, count($value), '?'));
                    $whereClauses[] = "{$field} IN ({$inPlaceholders})";
                    $params = array_merge($params, array_values($value));
                } else {
                    $whereClauses[] = "{$field} = ?";
                    $params[] = $value;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $result = $this->db->fetch($sql, $params);
        return (int)($result['count'] ?? 0);
    }

    public function exists(int $id): bool
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $result = $this->db->fetch($sql, [$id]);
        return $result !== null;
    }

    public function paginate(int $page = 1, int $perPage = 10, array $conditions = [], array $orderBy = []): array
    {
        $offset = ($page - 1) * $perPage;
        $total = $this->count($conditions);
        $items = $this->findAll($conditions, $orderBy, $perPage, $offset);
        
        return [
            'items' => $items,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ];
    }
} 