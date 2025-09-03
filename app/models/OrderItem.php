<?php

namespace App\Models;

use Core\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $fillable = ['order_id', 'product_id', 'quantity', 'price', 'created_at'];

    public function create(array $data): int
    {
        // Validate that the product exists and has sufficient stock
        $productModel = new Product();
        $product = $productModel->find($data['product_id']);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }
        
        if ($product['stock_quantity'] < $data['quantity']) {
            throw new \Exception('Insufficient stock');
        }
        
        // Decrease stock
        $productModel->decreaseStock($data['product_id'], $data['quantity']);
        
        return parent::create($data);
    }

    public function getItemsByOrder(int $orderId): array
    {
        $sql = "SELECT oi.*, p.name as product_name, p.description as product_description 
                FROM {$this->table} oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?";
        
        return $this->db->fetchAll($sql, [$orderId]);
    }

    public function getOrderTotal(int $orderId): float
    {
        $sql = "SELECT SUM(quantity * price) as total FROM {$this->table} WHERE order_id = ?";
        $result = $this->db->fetch($sql, [$orderId]);
        
        return (float)($result['total'] ?? 0);
    }

    public function deleteOrderItems(int $orderId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE order_id = ?";
        $stmt = $this->db->query($sql, [$orderId]);
        return $stmt->rowCount() > 0;
    }

    public function getOrderItemCount(int $orderId): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE order_id = ?";
        $result = $this->db->fetch($sql, [$orderId]);
        
        return (int)($result['count'] ?? 0);
    }

    public function getPopularProducts(int $limit = 10): array
    {
        $sql = "SELECT p.id, p.name, p.description, p.price, 
                       SUM(oi.quantity) as total_ordered
                FROM {$this->table} oi 
                JOIN products p ON oi.product_id = p.id 
                JOIN orders o ON oi.order_id = o.id 
                WHERE o.status = 'completed'
                GROUP BY p.id 
                ORDER BY total_ordered DESC 
                LIMIT " . (int)$limit;
        
        return $this->db->fetchAll($sql);
    }

    public function getOrderItemsWithProduct(int $orderId): array
    {
        $sql = "SELECT oi.*, p.name as product_name, p.description as product_description, p.image_url 
                FROM {$this->table} oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?";
        
        return $this->db->fetchAll($sql, [$orderId]);
    }

    public function getOrderSummary(int $orderId): array
    {
        $items = $this->getItemsByOrder($orderId);
        $total = $this->getOrderTotal($orderId);
        $itemCount = count($items);
        
        return [
            'items' => $items,
            'total' => $total,
            'item_count' => $itemCount
        ];
    }
} 