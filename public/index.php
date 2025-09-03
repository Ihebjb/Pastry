<?php

require_once '../vendor/autoload.php';
require_once '../config/config.php';

use Core\Router;

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create router instance
$router = new Router();

// Define routes
$router->add('', ['controller' => 'HomeController', 'action' => 'index']);
$router->add('home', ['controller' => 'HomeController', 'action' => 'index']);
$router->add('about', ['controller' => 'HomeController', 'action' => 'about']);
$router->add('contact', ['controller' => 'HomeController', 'action' => 'contact']);

// Auth routes
$router->add('auth/login', ['controller' => 'AuthController', 'action' => 'login']);
$router->add('auth/register', ['controller' => 'AuthController', 'action' => 'register']);
$router->add('auth/logout', ['controller' => 'AuthController', 'action' => 'logout']);
// Password reset
$router->add('auth/forgot', ['controller' => 'AuthController', 'action' => 'forgotPassword']);
$router->add('auth/reset-password', ['controller' => 'AuthController', 'action' => 'resetPassword']);

// User routes
$router->add('users', ['controller' => 'UserController', 'action' => 'index']);
$router->add('users/create', ['controller' => 'UserController', 'action' => 'create']);
$router->add('users/edit/{id:\d+}', ['controller' => 'UserController', 'action' => 'edit']);
$router->add('users/delete/{id:\d+}', ['controller' => 'UserController', 'action' => 'delete']);
$router->add('users/profile', ['controller' => 'UserController', 'action' => 'profile']);

// Category routes
$router->add('categories', ['controller' => 'CategoryController', 'action' => 'index']);
$router->add('categories/create', ['controller' => 'CategoryController', 'action' => 'create']);
$router->add('categories/edit/{id:\d+}', ['controller' => 'CategoryController', 'action' => 'edit']);
$router->add('categories/delete/{id:\d+}', ['controller' => 'CategoryController', 'action' => 'delete']);
$router->add('categories/toggle-active/{id:\d+}', ['controller' => 'CategoryController', 'action' => 'toggleActive']);
$router->add('categories/update-sort-order', ['controller' => 'CategoryController', 'action' => 'updateSortOrder']);

// Product routes
$router->add('products', ['controller' => 'ProductController', 'action' => 'index']);
$router->add('products/create', ['controller' => 'ProductController', 'action' => 'create']);
$router->add('products/edit/{id:\d+}', ['controller' => 'ProductController', 'action' => 'edit']);
$router->add('products/delete/{id:\d+}', ['controller' => 'ProductController', 'action' => 'delete']);
$router->add('products/{id:\d+}', ['controller' => 'ProductController', 'action' => 'show']);
$router->add('products/toggle-featured/{id:\d+}', ['controller' => 'ProductController', 'action' => 'toggleFeatured']);
$router->add('products/toggle-active/{id:\d+}', ['controller' => 'ProductController', 'action' => 'toggleActive']);
$router->add('catalog', ['controller' => 'ProductController', 'action' => 'catalog']);

// Order routes
$router->add('orders', ['controller' => 'OrderController', 'action' => 'index']);
$router->add('orders/create', ['controller' => 'OrderController', 'action' => 'create']);
$router->add('orders/{id:\d+}', ['controller' => 'OrderController', 'action' => 'show']);
$router->add('orders/{id:\d+}/status', ['controller' => 'OrderController', 'action' => 'updateStatus']);
$router->add('orders/{id:\d+}/cancel', ['controller' => 'OrderController', 'action' => 'cancel']);
$router->add('orders/{id:\d+}/delete', ['controller' => 'OrderController', 'action' => 'delete']);
$router->add('cart', ['controller' => 'OrderController', 'action' => 'cart']);
$router->add('cart/add', ['controller' => 'OrderController', 'action' => 'addToCart']);
$router->add('cart/remove', ['controller' => 'OrderController', 'action' => 'removeFromCart']);
$router->add('checkout', ['controller' => 'OrderController', 'action' => 'checkout']);

// Dashboard routes
$router->add('dashboard', ['controller' => 'DashboardController', 'action' => 'index']);
$router->add('admin', ['controller' => 'AdminController', 'action' => 'index']);
// Admin management routes
$router->add('admin/users', ['controller' => 'AdminController', 'action' => 'users']);
$router->add('admin/products', ['controller' => 'AdminController', 'action' => 'products']);
$router->add('admin/orders', ['controller' => 'AdminController', 'action' => 'orders']);
$router->add('admin/reports', ['controller' => 'AdminController', 'action' => 'reports']);
$router->add('admin/settings', ['controller' => 'AdminController', 'action' => 'settings']);
$router->add('admin/test-email', ['controller' => 'AdminController', 'action' => 'testEmail']);
$router->add('admin/user-management', ['controller' => 'AdminController', 'action' => 'userManagement']);
$router->add('admin/product-management', ['controller' => 'AdminController', 'action' => 'productManagement']);

// Get the URL path
$url = trim($_SERVER['REQUEST_URI'], '/');
$url = strtok($url, '?');

// Remove the project folder from the URL if it exists
$projectFolder = basename(dirname(__DIR__));
if (strpos($url, $projectFolder) === 0) {
    $url = substr($url, strlen($projectFolder));
}
$url = trim($url, '/');

try {
    $router->dispatch($url);
} catch (Exception $e) {
    if ($e->getCode() === 404) {
        http_response_code(404);
        echo '<h1>Page Not Found</h1>';
        echo '<p>The requested page could not be found.</p>';
        echo '<a href="/">Go Home</a>';
    } else {
        http_response_code(500);
        echo '<h1>Server Error</h1>';
        echo '<p>An error occurred while processing your request.</p>';
        if (defined('APP_DEBUG') && APP_DEBUG) {
            echo '<p>Error: ' . $e->getMessage() . '</p>';
        }
    }
} 