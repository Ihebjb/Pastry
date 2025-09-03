<?php

namespace App\Models;

use Core\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'description', 'price', 'stock_quantity', 'category_id', 'image_url', 'is_featured', 'is_active', 'created_at', 'updated_at'];

    public function create(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $sql = "INSERT INTO {$this->table} (name, description, price, stock_quantity, category_id, image_url, is_featured, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $result = $this->db->query($sql, [
            $data['name'],
            $data['description'],
            $data['price'],
            $data['stock_quantity'],
            $data['category_id'] ?? null,
            $data['image_url'] ?? null,
            $data['is_featured'] ?? false,
            $data['is_active'] ?? true
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        
        return 0;
    }

    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $sql = "UPDATE {$this->table} SET name = ?, description = ?, price = ?, stock_quantity = ?, category_id = ?, image_url = ?, is_featured = ?, is_active = ?, updated_at = ? WHERE id = ?";
        
        $stmt = $this->db->query($sql, [
            $data['name'],
            $data['description'],
            $data['price'],
            $data['stock_quantity'],
            $data['category_id'] ?? null,
            $data['image_url'] ?? null,
            $data['is_featured'] ?? false,
            $data['is_active'] ?? true,
            $data['updated_at'],
            $id
        ]);
        
        return $stmt !== false && $stmt->rowCount() > 0;
    }

    public function getProductsWithCategory(int $page = 1, array $filters = []): array
    {
        $whereClauses = ['p.is_active = 1'];
        $params = [];
        
        if (!empty($filters['search'])) {
            $whereClauses[] = "(p.name LIKE ? OR p.description LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['category_id'])) {
            $whereClauses[] = "p.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['category'])) {
            $whereClauses[] = "c.slug = ?";
            $params[] = $filters['category'];
        }
        
        if (isset($filters['min_price'])) {
            $whereClauses[] = "p.price >= ?";
            $params[] = $filters['min_price'];
        }
        
        if (isset($filters['max_price'])) {
            $whereClauses[] = "p.price <= ?";
            $params[] = $filters['max_price'];
        }
        
        $whereClause = implode(' AND ', $whereClauses);
        
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE {$whereClause} 
                ORDER BY p.is_featured DESC, p.name ASC";
        
        $products = $this->db->fetchAll($sql, $params);
        
        $total = count($products);
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        return [
            'items' => array_slice($products, $offset, $perPage),
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage
        ];
    }

    public function getFeaturedProducts(int $limit = 6): array
    {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.is_featured = 1 AND p.is_active = 1 AND p.stock_quantity > 0 
                ORDER BY p.name ASC 
                LIMIT " . (int)$limit;
        
        return $this->db->fetchAll($sql);
    }

    public function getProductsByCategory(int $categoryId, int $page = 1): array
    {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id = ? AND p.is_active = 1 AND p.stock_quantity > 0 
                ORDER BY p.name ASC";
        
        $products = $this->db->fetchAll($sql, [$categoryId]);
        
        $total = count($products);
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        return [
            'items' => array_slice($products, $offset, $perPage),
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage
        ];
    }

    public function getProductsByCategorySlug(string $categorySlug, int $page = 1): array
    {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM {$this->table} p 
                JOIN categories c ON p.category_id = c.id 
                WHERE c.slug = ? AND p.is_active = 1 AND p.stock_quantity > 0 
                ORDER BY p.name ASC";
        
        $products = $this->db->fetchAll($sql, [$categorySlug]);
        
        $total = count($products);
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        return [
            'items' => array_slice($products, $offset, $perPage),
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage
        ];
    }



    public function getLowStockProducts(int $limit = 10): array
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.stock_quantity <= 10 AND p.is_active = 1 
                ORDER BY p.stock_quantity ASC 
                LIMIT " . (int)$limit;
        
        return $this->db->fetchAll($sql);
    }

    public function updateStock(int $id, int $quantity): bool
    {
        $sql = "UPDATE {$this->table} SET stock_quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $result = $this->db->query($sql, [$quantity, $id]);
        return $result !== false && $result->rowCount() > 0;
    }

    public function decreaseStock(int $id, int $quantity): bool
    {
        $sql = "UPDATE {$this->table} SET stock_quantity = stock_quantity - ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND stock_quantity >= ?";
        $result = $this->db->query($sql, [$quantity, $id, $quantity]);
        return $result !== false && $result->rowCount() > 0;
    }

    public function toggleFeatured(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET is_featured = NOT is_featured, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $result = $this->db->query($sql, [$id]);
        return $result !== false && $result->rowCount() > 0;
    }

    public function toggleActive(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET is_active = NOT is_active, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $result = $this->db->query($sql, [$id]);
        return $result !== false && $result->rowCount() > 0;
    }

    public function getProductWithCategory(int $id): ?array
    {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ? AND p.is_active = 1";
        
        return $this->db->fetch($sql, [$id]);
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
        $sql = "SELECT p.*, c.name as category_name FROM {$this->table} p LEFT JOIN categories c ON p.category_id = c.id";
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "p.{$field} = ?";
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        // Add ordering
        if (!empty($orderBy)) {
            $orderClauses = [];
            foreach ($orderBy as $field => $direction) {
                $orderClauses[] = "p.{$field} " . strtoupper($direction);
            }
            $sql .= " ORDER BY " . implode(', ', $orderClauses);
        } else {
            $sql .= " ORDER BY p.name ASC";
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

    public function searchProducts(string $search, int $page = 1): array
    {
        // Get total count
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} WHERE name LIKE ? OR description LIKE ?";
        $searchTerm = "%{$search}%";
        $totalResult = $this->db->fetch($countSql, [$searchTerm, $searchTerm]);
        $total = $totalResult['count'];
        
        // Calculate pagination
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        // Get products for current page
        $sql = "SELECT p.*, c.name as category_name FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.name LIKE ? OR p.description LIKE ? 
                ORDER BY p.name ASC LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        $products = $this->db->fetchAll($sql, [$searchTerm, $searchTerm]);
        
        return [
            'items' => $products,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ];
    }
} 