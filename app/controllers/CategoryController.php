<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin');
        
        $categoryModel = new Category();
        $categories = $categoryModel->getCategoriesWithProductCount();
        
        $this->render('categories/index', [
            'categories' => $categories,
            'pageTitle' => 'Manage Categories'
        ]);
    }

    public function create(): void
    {
        $this->requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'slug' => $this->createSlug($_POST['name']),
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active'])
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'public/uploads/categories/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($fileExtension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $fileExtension;
                    $uploadPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                        $data['image_url'] = 'uploads/categories/' . $fileName;
                    }
                }
            }
            
            $errors = $this->validateInput($data, [
                'name' => 'required|min:2',
                'description' => 'required|min:10',
                'slug' => 'required|min:2'
            ]);
            
            if (empty($errors)) {
                $categoryModel = new Category();
                $categoryId = $categoryModel->create($data);
                if ($categoryId > 0) {
                    $this->setFlash('success', 'Category created successfully!');
                    $this->redirect('/categories');
                    return;
                } else {
                    $errors['general'] = 'Failed to create category.';
                }
            }
            
            $this->render('categories/create', [
                'errors' => $errors,
                'data' => $data,
                'pageTitle' => 'Create Category'
            ]);
            return;
        }
        
        $this->render('categories/create', [
            'pageTitle' => 'Create Category'
        ]);
    }

    public function edit(int $id): void
    {
        $this->requireRole('admin');
        
        $categoryModel = new Category();
        $category = $categoryModel->find($id);
        
        if (!$category) {
            $this->redirect('/categories');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'slug' => $this->createSlug($_POST['name']),
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active'])
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'public/uploads/categories/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($fileExtension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $fileExtension;
                    $uploadPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                        // Delete old image if exists
                        if (!empty($category['image_url']) && file_exists('public/' . $category['image_url'])) {
                            unlink('public/' . $category['image_url']);
                        }
                        $data['image_url'] = 'uploads/categories/' . $fileName;
                    }
                }
            } else {
                // Keep existing image
                $data['image_url'] = $category['image_url'];
            }
            
            $errors = $this->validateInput($data, [
                'name' => 'required|min:2',
                'description' => 'required|min:10',
                'slug' => 'required|min:2'
            ]);
            
            if (empty($errors)) {
                if ($categoryModel->update($id, $data)) {
                    $this->setFlash('success', 'Category updated successfully!');
                    $this->redirect('/categories');
                    return;
                } else {
                    $errors['general'] = 'Failed to update category.';
                }
            }
            
            $this->render('categories/edit', [
                'errors' => $errors,
                'data' => $data,
                'category' => $category,
                'pageTitle' => 'Edit Category'
            ]);
            return;
        }
        
        $this->render('categories/edit', [
            'category' => $category,
            'pageTitle' => 'Edit Category'
        ]);
    }

    public function delete(int $id): void
    {
        $this->requireRole('admin');
        
        $categoryModel = new Category();
        $category = $categoryModel->find($id);
        
        if ($category) {
            // Delete image if exists
            if (!empty($category['image_url']) && file_exists('public/' . $category['image_url'])) {
                unlink('public/' . $category['image_url']);
            }
            
            if ($categoryModel->delete($id)) {
                $this->setFlash('success', 'Category deleted successfully!');
            } else {
                $this->setFlash('error', 'Failed to delete category.');
            }
        }
        
        $this->redirect('/categories');
    }

    public function toggleActive(int $id): void
    {
        $this->requireRole('admin');
        
        $categoryModel = new Category();
        if ($categoryModel->toggleActive($id)) {
            $this->setFlash('success', 'Category active status updated!');
        } else {
            $this->setFlash('error', 'Failed to update category active status.');
        }
        
        $this->redirect('/categories');
    }

    public function updateSortOrder(): void
    {
        $this->requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sort_order'])) {
            $categoryModel = new Category();
            $sortOrders = $_POST['sort_order'];
            
            foreach ($sortOrders as $id => $sortOrder) {
                $categoryModel->updateSortOrder((int)$id, (int)$sortOrder);
            }
            
            $this->setFlash('success', 'Category order updated successfully!');
        }
        
        $this->redirect('/categories');
    }

    private function createSlug(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        return $slug;
    }
}
