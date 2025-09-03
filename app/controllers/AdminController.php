<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class AdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function index(): void
    {
        $this->redirect('/dashboard');
    }
    
    public function users(): void
    {
        $this->requireRole('admin');
        
        $userModel = new User();
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        
        if (!empty($search)) {
            $users = $userModel->searchUsers($search, $page);
        } else {
            $users = $userModel->paginate($page, ITEMS_PER_PAGE, [], ['created_at' => 'DESC']);
        }
        
        $this->render('admin/users', [
            'users' => $users,
            'search' => $search
        ]);
    }
    
    public function products(): void
    {
        $this->requireRole('admin');
        
        $productModel = new Product();
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        
        if (!empty($search)) {
            $products = $productModel->searchProducts($search, $page);
        } else {
            $products = $productModel->paginate($page, ITEMS_PER_PAGE, [], ['name' => 'ASC']);
        }
        
        $this->render('admin/products', [
            'products' => $products,
            'search' => $search
        ]);
    }
    
    public function orders(): void
    {
        $this->requireRole('admin');
        
        $orderModel = new Order();
        $page = $_GET['page'] ?? 1;
        $status = $_GET['status'] ?? '';
        
        $filters = [];
        if (!empty($status)) {
            $filters['status'] = $status;
        }
        
        $orders = $orderModel->getOrdersWithUserInfo($page, $filters);
        
        $this->render('admin/orders', [
            'orders' => $orders,
            'status' => $status
        ]);
    }
    
    public function reports(): void
    {
        $this->requireRole('admin');
        
        $orderModel = new Order();
        $productModel = new Product();
        
        $orderStats = $orderModel->getOrderStats();
        $orderItemModel = new \App\Models\OrderItem();
        $popularProducts = $orderItemModel->getPopularProducts(10);
        $lowStockProducts = $productModel->getLowStockProducts(20);
        
        $this->render('admin/reports', [
            'orderStats' => $orderStats,
            'popularProducts' => $popularProducts,
            'lowStockProducts' => $lowStockProducts
        ]);
    }
    
    public function settings(): void
    {
        $this->requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle settings update
            $this->setFlash('success', 'Settings updated successfully!');
            $this->redirect('/admin/settings');
            return;
        }
        
        $this->render('admin/settings');
    }

    public function testEmail(): void
    {
        $this->requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        try {
            $emailService = new \Core\EmailService();
            $result = $emailService->testConnection();
            
            header('Content-Type: application/json');
            echo json_encode($result);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Error testing email: ' . $e->getMessage()
            ]);
        }
    }

    public function userManagement(): void
    {
        $this->requireRole('admin');
        
        $userModel = new User();
        $page = $_GET['page'] ?? 1;
        $role = $_GET['role'] ?? '';
        
        if (!empty($role)) {
            $users = $userModel->getUsersByRole($role, $page);
        } else {
            $users = $userModel->paginate($page, ITEMS_PER_PAGE, [], ['created_at' => 'DESC']);
        }
        
        $this->render('admin/user-management', [
            'users' => $users,
            'role' => $role
        ]);
    }

    public function productManagement(): void
    {
        $this->requireRole('admin');
        
        $productModel = new Product();
        $page = $_GET['page'] ?? 1;
        $category = $_GET['category'] ?? '';
        
        if (!empty($category)) {
            $products = $productModel->getProductsByCategory($category, $page);
        } else {
            $products = $productModel->paginate($page, ITEMS_PER_PAGE, [], ['name' => 'ASC']);
        }
        
        $this->render('admin/product-management', [
            'products' => $products,
            'category' => $category
        ]);
    }
} 