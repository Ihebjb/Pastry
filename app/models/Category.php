<?php

namespace App\Models;

use Core\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name', 'description', 'slug', 'image_url', 'sort_order', 'is_active', 'created_at', 'updated_at'];

    public function getActiveCategories(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY sort_order ASC, name ASC";
        return $this->db->fetchAll($sql);
    }

    public function getCategoriesWithProductCount(): array
    {
        $sql = "SELECT c.*, COUNT(p.id) as product_count 
                FROM {$this->table} c 
                LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1 
                WHERE c.is_active = 1 
                GROUP BY c.id 
                ORDER BY c.sort_order ASC, c.name ASC";
        return $this->db->fetchAll($sql);
    }

    public function getCategoryBySlug(string $slug): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE slug = ? AND is_active = 1";
        return $this->db->fetch($sql, [$slug]);
    }

    public function getFeaturedCategories(int $limit = 6): array
    {
        $sql = "SELECT c.*, COUNT(p.id) as product_count 
                FROM {$this->table} c 
                LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1 
                WHERE c.is_active = 1 
                GROUP BY c.id 
                ORDER BY c.sort_order ASC, c.name ASC 
                LIMIT " . (int)$limit;
        return $this->db->fetchAll($sql);
    }

    public function updateSortOrder(int $id, int $sortOrder): bool
    {
        $sql = "UPDATE {$this->table} SET sort_order = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $result = $this->db->query($sql, [$sortOrder, $id]);
        return $result !== false && $result->rowCount() > 0;
    }

    public function toggleActive(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET is_active = NOT is_active, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $result = $this->db->query($sql, [$id]);
        return $result !== false && $result->rowCount() > 0;
    }

    public function getCategoriesForSelect(): array
    {
        $categories = $this->getActiveCategories();
        $result = [];
        foreach ($categories as $category) {
            $result[$category['id']] = $category['name'];
        }
        return $result;
    }
}
