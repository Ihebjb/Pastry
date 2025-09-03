<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        
        $userRole = $this->user['role'];
        
        switch ($userRole) {
            case 'admin':
                $this->adminDashboard();
                break;
            case 'preparer':
                $this->preparerDashboard();
                break;
            default:
                $this->clientDashboard();
                break;
        }
    }
    
    private function adminDashboard(): void
    {
        $orderModel = new Order();
        $productModel = new Product();
        $userModel = new User();
        
        $stats = $orderModel->getOrderStats();
        $lowStockProducts = $productModel->getLowStockProducts(10);
        $recentOrders = $orderModel->getOrdersWithUserInfo(1, [], 5);
        $totalUsers = count($userModel->findAll());
        $totalProducts = count($productModel->findAll());
        
        $this->render('dashboard/admin', [
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
            'recentOrders' => $recentOrders,
            'totalUsers' => $totalUsers,
            'totalProducts' => $totalProducts
        ]);
    }
    
    private function preparerDashboard(): void
    {
        $orderModel = new Order();
        
        $pendingOrders = $orderModel->getPendingOrdersWithLimit(10);
        $inPreparationOrders = $orderModel->getOrdersInPreparationWithLimit(10);
        
        $this->render('dashboard/preparer', [
            'pendingOrders' => $pendingOrders,
            'inPreparationOrders' => $inPreparationOrders
        ]);
    }
    
    private function clientDashboard(): void
    {
        $orderModel = new Order();
        $productModel = new Product();
        
        $userOrders = $orderModel->getOrdersByUser($this->user['id'], 1, 5);
        $featuredProducts = $productModel->getFeaturedProducts(6);
        
        $this->render('dashboard/client', [
            'recentOrders' => $userOrders,
            'featuredProducts' => $featuredProducts
        ]);
    }
} 