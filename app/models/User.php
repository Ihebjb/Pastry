<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password', 'role', 'created_at', 'updated_at'];

    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }

    public function create(array $data): int
    {
        // Hash password before creating
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        // Set default role if not provided
        if (!isset($data['role'])) {
            $data['role'] = 'client';
        }
        
        // Set timestamps
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return parent::create($data);
    }

    public function update(int $id, array $data): bool
    {
        // Hash password if it's being updated
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        
        // Update timestamp
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return parent::update($id, $data);
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function getUsersByRole(string $role, int $page = 1): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE role = ? ORDER BY created_at DESC LIMIT " . ITEMS_PER_PAGE;
        $users = $this->db->fetchAll($sql, [$role]);
        
        $total = count($users);
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        return [
            'items' => array_slice($users, $offset, $perPage),
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage
        ];
    }

    public function getUsersByRoleWithLimit(string $role, int $limit): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE role = ? ORDER BY created_at DESC LIMIT " . (int)$limit;
        return $this->db->fetchAll($sql, [$role]);
    }

    public function searchUsers(string $search, int $page = 1): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC";
        $searchTerm = "%{$search}%";
        $users = $this->db->fetchAll($sql, [$searchTerm, $searchTerm]);
        
        $total = count($users);
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        return [
            'items' => array_slice($users, $offset, $perPage),
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ];
    }

    public function updateProfile(int $userId, array $data): bool
    {
        // Remove sensitive fields that shouldn't be updated via profile update
        unset($data['role'], $data['id']);
        
        return $this->update($userId, $data);
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        $user = $this->find($userId);
        if (!$user) {
            return false;
        }
        
        if (!$this->verifyPassword($currentPassword, $user['password'])) {
            return false;
        }
        
        return $this->update($userId, ['password' => $newPassword]);
    }

    public function paginate(int $page = 1, int $perPage = 10, array $conditions = [], array $orderBy = []): array
    {
        // Get total count
        $countSql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "{$field} = ?";
                $params[] = $value;
            }
            $countSql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $totalResult = $this->db->fetch($countSql, $params);
        $total = $totalResult['count'];
        
        // Calculate pagination
        $offset = ($page - 1) * $perPage;
        
        // Build query
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "{$field} = ?";
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        // Add ordering
        if (!empty($orderBy)) {
            $orderClauses = [];
            foreach ($orderBy as $field => $direction) {
                $orderClauses[] = "{$field} " . strtoupper($direction);
            }
            $sql .= " ORDER BY " . implode(', ', $orderClauses);
        } else {
            $sql .= " ORDER BY created_at DESC";
        }
        
        $sql .= " LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        
        $items = $this->db->fetchAll($sql, $params);
        
        return [
            'items' => $items,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ];
    }
} 