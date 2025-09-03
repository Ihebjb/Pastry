<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        
        $page = (int)($_GET['page'] ?? 1);
        $status = $_GET['status'] ?? '';
        
        $orderModel = new Order();
        
        if ($this->user['role'] === 'admin') {
            // Admin can see all orders
            $filters = [];
            if (!empty($status)) {
                $filters['status'] = $status;
            }
            $orders = $orderModel->getOrdersWithUserInfo($page, $filters);
        } elseif ($this->user['role'] === 'preparer') {
            // Preparer can see pending and in_preparation orders
            if (!empty($status) && in_array($status, ['pending', 'in_preparation'])) {
                $orders = $orderModel->getOrdersByStatus($status, $page);
            } else {
                $orders = $orderModel->getOrdersByStatus('pending', $page);
            }
        } else {
            // Clients can only see their own orders
            $orders = $orderModel->getOrdersByUser($this->user['id'], $page);
        }
        
        $this->render('orders/index', [
            'orders' => $orders,
            'status' => $status,
            'pageTitle' => 'Orders'
        ]);
    }

    public function show(int $id): void
    {
        $this->requireAuth();
        
        $orderModel = new Order();
        $order = $orderModel->getOrderWithItems($id);
        
        if (!$order) {
            $this->setFlash('error', 'Order not found.');
            $this->redirect('/orders');
            return;
        }
        
        // Check if user can view this order
        if ($this->user['role'] === 'client' && $order['user_id'] != $this->user['id']) {
            $this->setFlash('error', 'Access denied.');
            $this->redirect('/orders');
            return;
        }
        
        $this->render('orders/show', [
            'order' => $order,
            'pageTitle' => 'Order #' . $order['id']
        ]);
    }

    public function updateStatus(int $id): void
    {
        $this->requireRoles(['admin', 'preparer']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/orders');
            return;
        }
        
        $status = $_POST['status'] ?? '';
        $validStatuses = ['pending', 'in_preparation', 'completed', 'cancelled'];
        
        if (!in_array($status, $validStatuses)) {
            $this->setFlash('error', 'Invalid status.');
            $this->redirect('/orders/' . $id);
            return;
        }
        
        $orderModel = new Order();
        $order = $orderModel->find($id);
        
        if (!$order) {
            $this->setFlash('error', 'Order not found.');
            $this->redirect('/orders');
            return;
        }
        
        if ($orderModel->updateStatus($id, $status)) {
            $this->setFlash('success', 'Order status updated successfully!');
        } else {
            $this->setFlash('error', 'Failed to update order status.');
        }
        
        $this->redirect('/orders/' . $id);
    }

    public function delete(int $id): void
    {
        $this->requireRole('admin');

        $orderModel = new Order();
        $order = $orderModel->find($id);

        if (!$order) {
            $this->setFlash('error', 'Order not found.');
            $this->redirect('/orders');
            return;
        }

        // Deleting order will cascade delete items due to FK
        if ($orderModel->delete($id)) {
            $this->setFlash('success', 'Order deleted successfully.');
        } else {
            $this->setFlash('error', 'Failed to delete order.');
        }

        $this->redirect('/orders');
    }

    public function cancel(int $id): void
    {
        $this->requireAuth();

        $orderModel = new Order();
        $order = $orderModel->find($id);

        if (!$order) {
            $this->setFlash('error', 'Order not found.');
            $this->redirect('/orders');
            return;
        }

        // Only owner or admin can cancel
        if ($this->user['role'] !== 'admin' && $order['user_id'] != $this->user['id']) {
            $this->setFlash('error', 'Access denied.');
            $this->redirect('/orders');
            return;
        }

        if ($orderModel->cancelOrder($id)) {
            $this->setFlash('success', 'Order cancelled.');
        } else {
            $this->setFlash('error', 'Unable to cancel this order.');
        }

        $this->redirect('/orders/' . $id);
    }

    public function cart(): void
    {
        $this->requireAuth();
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $cart = $_SESSION['cart'] ?? [];
        $products = [];
        $total = 0;
        
        if (!empty($cart)) {
            $productModel = new Product();
            foreach ($cart as $productId => $quantity) {
                $product = $productModel->find($productId);
                if ($product && $product['stock_quantity'] >= $quantity) {
                    $product['cart_quantity'] = $quantity;
                    $product['subtotal'] = $product['price'] * $quantity;
                    $products[] = $product;
                    $total += $product['subtotal'];
                }
            }
        }
        
        $this->render('orders/cart', [
            'products' => $products,
            'total' => $total,
            'pageTitle' => 'Shopping Cart'
        ]);
    }

    public function addToCart(): void
    {
        $this->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/cart');
            return;
        }
        
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if ($productId <= 0 || $quantity <= 0) {
            $this->setFlash('error', 'Invalid product or quantity.');
            $this->redirect('/cart');
            return;
        }
        
        $productModel = new Product();
        $product = $productModel->find($productId);
        
        if (!$product) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('/cart');
            return;
        }
        
        if ($product['stock_quantity'] < $quantity) {
            $this->setFlash('error', 'Insufficient stock.');
            $this->redirect('/cart');
            return;
        }
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
        
        $this->setFlash('success', 'Product added to cart!');
        $this->redirect('/cart');
    }

    public function removeFromCart(): void
    {
        $this->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/cart');
            return;
        }
        
        $productId = (int)($_POST['product_id'] ?? 0);
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            $this->setFlash('success', 'Product removed from cart!');
        }
        
        $this->redirect('/cart');
    }

    public function checkout(): void
    {
        $this->requireAuth();
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $cart = $_SESSION['cart'] ?? [];
        
        if (empty($cart)) {
            $this->setFlash('error', 'Your cart is empty.');
            $this->redirect('/cart');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->db->beginTransaction();
                
                // Create order
                $orderModel = new Order();
                $orderId = $orderModel->create([
                    'user_id' => $this->user['id'],
                    'status' => 'pending'
                ]);
                
                // Create order items
                $orderItemModel = new OrderItem();
                $productModel = new Product();
                
                foreach ($cart as $productId => $quantity) {
                    $product = $productModel->find($productId);
                    if ($product && $product['stock_quantity'] >= $quantity) {
                        $orderItemModel->create([
                            'order_id' => $orderId,
                            'product_id' => $productId,
                            'quantity' => $quantity,
                            'price' => $product['price']
                        ]);
                    }
                }
                
                $this->db->commit();
                
                // Clear cart
                unset($_SESSION['cart']);
                
                $this->setFlash('success', 'Order placed successfully! Order #' . $orderId);
                $this->redirect('/orders/' . $orderId);
                return;
                
            } catch (\Exception $e) {
                $this->db->rollback();
                $this->setFlash('error', 'Order placement failed. Please try again.');
            }
        }
        
        // Show checkout form
        $products = [];
        $total = 0;
        
        $productModel = new Product();
        foreach ($cart as $productId => $quantity) {
            $product = $productModel->find($productId);
            if ($product && $product['stock_quantity'] >= $quantity) {
                $product['cart_quantity'] = $quantity;
                $product['subtotal'] = $product['price'] * $quantity;
                $products[] = $product;
                $total += $product['subtotal'];
            }
        }
        
        $this->render('orders/checkout', [
            'products' => $products,
            'total' => $total,
            'pageTitle' => 'Checkout'
        ]);
    }

    public function create(): void
    {
        $this->requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = (int)($_POST['user_id'] ?? 0);
            $productIds = $_POST['product_ids'] ?? [];
            $quantities = $_POST['quantities'] ?? [];
            
            if (empty($productIds) || empty($quantities)) {
                $this->setFlash('error', 'Please select products and quantities.');
                $this->redirect('/orders/create');
                return;
            }
            
            try {
                $this->db->beginTransaction();
                
                // Create order
                $orderModel = new Order();
                $orderId = $orderModel->create([
                    'user_id' => $userId,
                    'status' => 'pending'
                ]);
                
                // Create order items
                $orderItemModel = new OrderItem();
                $productModel = new Product();
                
                foreach ($productIds as $index => $productId) {
                    $quantity = (int)($quantities[$index] ?? 1);
                    if ($quantity > 0) {
                        $product = $productModel->find($productId);
                        if ($product && $product['stock_quantity'] >= $quantity) {
                            $orderItemModel->create([
                                'order_id' => $orderId,
                                'product_id' => $productId,
                                'quantity' => $quantity,
                                'price' => $product['price']
                            ]);
                        }
                    }
                }
                
                $this->db->commit();
                
                $this->setFlash('success', 'Order created successfully! Order #' . $orderId);
                $this->redirect('/orders/' . $orderId);
                return;
                
            } catch (\Exception $e) {
                $this->db->rollback();
                $this->setFlash('error', 'Order creation failed. Please try again.');
            }
        }
        
        // Get users and products for the form
        $userModel = new \App\Models\User();
        $users = $userModel->findAll(['role' => 'client'], ['name' => 'ASC']);
        
        $productModel = new Product();
        $products = $productModel->findAll(['stock_quantity' => '> 0'], ['name' => 'ASC']);
        
        $this->render('orders/create', [
            'users' => $users,
            'products' => $products,
            'pageTitle' => 'Create Order'
        ]);
    }
} 