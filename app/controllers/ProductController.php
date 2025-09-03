<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin');
        
        $productModel = new Product();
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        
        if (!empty($search)) {
            $products = $productModel->searchProducts($search, $page);
        } else {
            $products = $productModel->getProductsWithCategory($page);
        }
        
        $this->render('products/index', [
            'products' => $products,
            'search' => $search,
            'pageTitle' => 'Manage Products'
        ]);
    }

    public function create(): void
    {

        
        $this->requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'stock_quantity' => $_POST['stock_quantity'] ?? 0,
                'category_id' => !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
                'is_featured' => isset($_POST['is_featured']),
                'is_active' => isset($_POST['is_active'])
            ];
            
            // Handle image upload
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                
                $uploadDir = 'public/uploads/products/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                // Validate file size (max 5MB)
                if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                    $errors['image'] = 'Image file size must be less than 5MB';
                } else {
                    $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    
                    if (!in_array($fileExtension, $allowedExtensions)) {
                        $errors['image'] = 'Invalid file format. Allowed: JPG, JPEG, PNG, GIF, WebP';
                        file_put_contents('debug_log.txt', "Invalid file format: $fileExtension\n", FILE_APPEND);
                    } else {
                        $fileName = uniqid() . '.' . $fileExtension;
                        $uploadPath = $uploadDir . $fileName;
                        
                        file_put_contents('debug_log.txt', "Attempting upload to: $uploadPath\n", FILE_APPEND);
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                            $data['image_url'] = 'uploads/products/' . $fileName;
                            file_put_contents('debug_log.txt', "Upload successful! URL: " . $data['image_url'] . "\n", FILE_APPEND);
                        } else {
                            $errors['image'] = 'Failed to upload image';
                            file_put_contents('debug_log.txt', "move_uploaded_file failed\n", FILE_APPEND);
                        }
                    }
                }
            } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $errors['image'] = 'Error uploading image';
                file_put_contents('debug_log.txt', "Upload error: " . $_FILES['image']['error'] . "\n", FILE_APPEND);
            } else {
                file_put_contents('debug_log.txt', "No image file or no file uploaded\n", FILE_APPEND);
            }
            
            $errors = $this->validateInput($data, [
                'name' => 'required|min:2',
                'description' => 'required|min:10',
                'price' => 'required|numeric|min:0',
                'stock_quantity' => 'required|integer|min:0'
            ]);
            
            if (empty($errors)) {
                $productModel = new Product();
                $productId = $productModel->create($data);
                if ($productId > 0) {
                    $this->setFlash('success', 'Product created successfully!');
                    $this->redirect('/products');
                    return;
                } else {
                    $errors['general'] = 'Failed to create product.';
                }
            }
            
            $this->render('products/create', [
                'errors' => $errors,
                'data' => $data,
                'pageTitle' => 'Create Product'
            ]);
            return;
        }
        
        $categoryModel = new Category();
        $categories = $categoryModel->getCategoriesForSelect();
        
        $this->render('products/create', [
            'categories' => $categories,
            'pageTitle' => 'Create Product'
        ]);
    }

    public function edit(int $id): void
    {
        $this->requireRole('admin');
        
        $productModel = new Product();
        $product = $productModel->find($id);
        
        if (!$product) {
            $this->redirect('/products');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'stock_quantity' => $_POST['stock_quantity'] ?? 0,
                'category_id' => !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
                'is_featured' => isset($_POST['is_featured']),
                'is_active' => isset($_POST['is_active'])
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'public/uploads/products/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                // Validate file size (max 5MB)
                if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                    $errors['image'] = 'Image file size must be less than 5MB';
                } else {
                    $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    
                    if (!in_array($fileExtension, $allowedExtensions)) {
                        $errors['image'] = 'Invalid file format. Allowed: JPG, JPEG, PNG, GIF, WebP';
                    } else {
                        $fileName = uniqid() . '.' . $fileExtension;
                        $uploadPath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                            // Delete old image if exists
                            if (!empty($product['image_url']) && file_exists('public/' . $product['image_url'])) {
                                unlink('public/' . $product['image_url']);
                            }
                            $data['image_url'] = 'uploads/products/' . $fileName;
                        } else {
                            $errors['image'] = 'Failed to upload image';
                        }
                    }
                }
            } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $errors['image'] = 'Error uploading image';
            } else {
                // Keep existing image
                $data['image_url'] = $product['image_url'];
            }
            
            $errors = $this->validateInput($data, [
                'name' => 'required|min:2',
                'description' => 'required|min:10',
                'price' => 'required|numeric|min:0',
                'stock_quantity' => 'required|integer|min:0'
            ]);
            
            if (empty($errors)) {
                if ($productModel->update($id, $data)) {
                    $this->setFlash('success', 'Product updated successfully!');
                    $this->redirect('/products');
                    return;
                } else {
                    $errors['general'] = 'Failed to update product.';
                }
            }
            
            $this->render('products/edit', [
                'errors' => $errors,
                'data' => $data,
                'product' => $product,
                'pageTitle' => 'Edit Product'
            ]);
            return;
        }
        
        $categoryModel = new Category();
        $categories = $categoryModel->getCategoriesForSelect();
        
        $this->render('products/edit', [
            'product' => $product,
            'categories' => $categories,
            'pageTitle' => 'Edit Product'
        ]);
    }

    public function delete(int $id): void
    {
        $this->requireRole('admin');
        
        $productModel = new Product();
        $product = $productModel->find($id);
        
        if ($product) {
            // Delete image if exists
            if (!empty($product['image_url']) && file_exists('public/' . $product['image_url'])) {
                unlink('public/' . $product['image_url']);
            }
            
            if ($productModel->delete($id)) {
                $this->setFlash('success', 'Product deleted successfully!');
            } else {
                $this->setFlash('error', 'Failed to delete product.');
            }
        }
        
        $this->redirect('/products');
    }

    public function show(int $id): void
    {
        $productModel = new Product();
        $product = $productModel->getProductWithCategory($id);
        
        if (!$product) {
            $this->redirect('/catalog');
            return;
        }
        
        $this->render('products/show', [
            'product' => $product,
            'pageTitle' => $product['name']
        ]);
    }

    public function catalog(): void
    {
        $productModel = new Product();
        $categoryModel = new \App\Models\Category();
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        
        $filters = [];
        if (!empty($search)) {
            $filters['search'] = $search;
        }
        if (!empty($category)) {
            $filters['category'] = $category;
        }
        
        $products = $productModel->getProductsWithCategory($page, $filters);
        $categories = $categoryModel->getActiveCategories();
        
        $this->render('products/catalog', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'pageTitle' => 'Product Catalog'
        ]);
    }

    public function toggleFeatured(int $id): void
    {
        $this->requireRole('admin');
        
        $productModel = new Product();
        if ($productModel->toggleFeatured($id)) {
            $this->setFlash('success', 'Product featured status updated!');
        } else {
            $this->setFlash('error', 'Failed to update product featured status.');
        }
        
        $this->redirect('/products');
    }

    public function toggleActive(int $id): void
    {
        $this->requireRole('admin');
        
        $productModel = new Product();
        if ($productModel->toggleActive($id)) {
            $this->setFlash('success', 'Product active status updated!');
        } else {
            $this->setFlash('error', 'Failed to update product active status.');
        }
        
        $this->redirect('/products');
    }
} 