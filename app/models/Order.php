<?php

namespace App\Models;

use Core\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = ['user_id', 'status', 'total_amount', 'notes', 'created_at', 'updated_at'];

    public function create(array $data): int
    {
        // Set default status if not provided
        if (!isset($data['status'])) {
            $data['status'] = 'pending';
        }
        
        // Set timestamps
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return parent::create($data);
    }

    public function update(int $id, array $data): bool
    {
        // Update timestamp
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return parent::update($id, $data);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $validStatuses = ['pending', 'in_preparation', 'completed', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            return false;
        }
        
        return $this->update($id, ['status' => $status]);
    }

    public function getOrdersByUser(int $userId, int $page = 1, int $limit = null): array
    {
        if ($limit) {
            $sql = "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC LIMIT " . (int)$limit;
            return $this->db->fetchAll($sql, [$userId]);
        }
        
        // Get total count
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ?";
        $totalResult = $this->db->fetch($countSql, [$userId]);
        $total = $totalResult['count'];
        
        // Calculate pagination
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        // Get orders for current page
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        $orders = $this->db->fetchAll($sql, [$userId]);
        
        return [
            'items' => $orders,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ];
    }

    public function getOrdersByStatus(string $status, int $page = 1): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = ? ORDER BY created_at ASC LIMIT " . ITEMS_PER_PAGE;
        $orders = $this->db->fetchAll($sql, [$status]);
        
        $total = count($orders);
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        return [
            'items' => array_slice($orders, $offset, $perPage),
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage
        ];
    }

    public function getOrdersByStatusWithLimit(string $status, int $limit): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = ? ORDER BY created_at ASC LIMIT " . (int)$limit;
        return $this->db->fetchAll($sql, [$status]);
    }

    public function getPendingOrders(): array
    {
        return $this->findAll(['status' => 'pending'], ['created_at' => 'ASC']);
    }

    public function getOrdersInPreparation(): array
    {
        return $this->findAll(['status' => 'in_preparation'], ['created_at' => 'ASC']);
    }

    public function getPendingOrdersWithLimit(int $limit): array
    {
        return $this->getOrdersByStatusWithLimit('pending', $limit);
    }

    public function getOrdersInPreparationWithLimit(int $limit): array
    {
        return $this->getOrdersByStatusWithLimit('in_preparation', $limit);
    }

    public function getOrderWithItems(int $orderId): ?array
    {
        $order = $this->find($orderId);
        if (!$order) {
            return null;
        }
        
        // Get order items
        $orderItemModel = new OrderItem();
        $items = $orderItemModel->getItemsByOrder($orderId);
        
        $order['items'] = $items;
        
        return $order;
    }

    public function getOrdersWithUserInfo(int $page = 1, array $filters = [], int $limit = null): array
    {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM {$this->table} o 
                JOIN users u ON o.user_id = u.id";
        
        $whereClauses = [];
        $params = [];
        
        if (!empty($filters['status'])) {
            $whereClauses[] = "o.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['user_id'])) {
            $whereClauses[] = "o.user_id = ?";
            $params[] = $filters['user_id'];
        }
        
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $sql .= " ORDER BY o.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        $orders = $this->db->fetchAll($sql, $params);
        
        if ($limit) {
            return $orders;
        }
        
        $total = count($orders);
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        return [
            'items' => array_slice($orders, $offset, $perPage),
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ];
    }

    public function getOrderStats(): array
    {
        $sql = "SELECT 
                    status,
                    COUNT(*) as count,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status = 'in_preparation' THEN 1 ELSE 0 END) as in_preparation_count
                FROM {$this->table} 
                GROUP BY status";
        
        $results = $this->db->fetchAll($sql);
        
        $stats = [
            'total' => 0,
            'completed' => 0,
            'pending' => 0,
            'in_preparation' => 0,
            'cancelled' => 0
        ];
        
        foreach ($results as $result) {
            $stats['total'] += $result['count'];
            $stats[$result['status']] = $result['count'];
        }
        
        return $stats;
    }

    public function cancelOrder(int $orderId): bool
    {
        $order = $this->find($orderId);
        if (!$order || $order['status'] === 'completed') {
            return false;
        }
        
        // Restore stock if order is cancelled
        if (in_array($order['status'], ['pending', 'in_preparation'])) {
            $orderItemModel = new OrderItem();
            $items = $orderItemModel->getItemsByOrder($orderId);
            
            $productModel = new Product();
            foreach ($items as $item) {
                $productModel->updateStock($item['product_id'], $item['quantity']);
            }
        }
        
        return $this->updateStatus($orderId, 'cancelled');
    }
} 