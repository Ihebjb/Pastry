<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin');
        
        $page = (int)($_GET['page'] ?? 1);
        $role = $_GET['role'] ?? '';
        $search = $_GET['search'] ?? '';
        
        $userModel = new User();
        
        if (!empty($search)) {
            $users = $userModel->searchUsers($search, $page);
        } elseif (!empty($role)) {
            $users = $userModel->getUsersByRole($role, $page);
        } else {
            $users = $userModel->paginate($page, ITEMS_PER_PAGE, [], ['created_at' => 'DESC']);
        }
        
        $this->render('users/index', [
            'users' => $users,
            'role' => $role,
            'search' => $search,
            'pageTitle' => 'Manage Users'
        ]);
    }

    public function create(): void
    {
        $this->requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'password_confirm' => $_POST['password_confirm'] ?? '',
                'role' => $_POST['role'] ?? 'client'
            ];
            
            $errors = $this->validateInput($data, [
                'name' => 'required|min:2',
                'email' => 'required|email',
                'password' => 'required|min:6',
                'role' => 'required'
            ]);
            
            // Additional validation
            if ($data['password'] !== $data['password_confirm']) {
                $errors['password_confirm'] = 'Passwords do not match';
            }
            
            $validRoles = ['admin', 'preparer', 'client'];
            if (!in_array($data['role'], $validRoles)) {
                $errors['role'] = 'Invalid role selected';
            }
            
            if (empty($errors)) {
                $userModel = new User();
                
                // Check if email already exists
                if ($userModel->findByEmail($data['email'])) {
                    $errors['email'] = 'Email already exists';
                } else {
                    try {
                        $userId = $userModel->create([
                            'name' => $data['name'],
                            'email' => $data['email'],
                            'password' => $data['password'],
                            'role' => $data['role']
                        ]);
                        
                        $this->setFlash('success', 'User created successfully!');
                        $this->redirect('/users');
                        return;
                    } catch (\Exception $e) {
                        $errors['general'] = 'User creation failed. Please try again.';
                    }
                }
            }
            
            $this->render('users/create', [
                'errors' => $errors,
                'data' => $data,
                'pageTitle' => 'Create User'
            ]);
            return;
        }
        
        $this->render('users/create', [
            'pageTitle' => 'Create User'
        ]);
    }

    public function edit(int $id): void
    {
        $this->requireRole('admin');
        
        $userModel = new User();
        $user = $userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/users');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'role' => $_POST['role'] ?? 'client'
            ];
            
            $errors = $this->validateInput($data, [
                'name' => 'required|min:2',
                'email' => 'required|email',
                'role' => 'required'
            ]);
            
            $validRoles = ['admin', 'preparer', 'client'];
            if (!in_array($data['role'], $validRoles)) {
                $errors['role'] = 'Invalid role selected';
            }
            
            if (empty($errors)) {
                // Check if email already exists for another user
                $existingUser = $userModel->findByEmail($data['email']);
                if ($existingUser && $existingUser['id'] != $id) {
                    $errors['email'] = 'Email already exists';
                } else {
                    try {
                        if ($userModel->update($id, $data)) {
                            $this->setFlash('success', 'User updated successfully!');
                            $this->redirect('/users');
                            return;
                        } else {
                            $errors['general'] = 'User update failed. Please try again.';
                        }
                    } catch (\Exception $e) {
                        $errors['general'] = 'User update failed. Please try again.';
                    }
                }
            }
            
            $this->render('users/edit', [
                'errors' => $errors,
                'user' => $user,
                'data' => $data,
                'pageTitle' => 'Edit User'
            ]);
            return;
        }
        
        $this->render('users/edit', [
            'user' => $user,
            'data' => $user,
            'pageTitle' => 'Edit User'
        ]);
    }

    public function delete(int $id): void
    {
        $this->requireRole('admin');
        
        // Prevent admin from deleting themselves
        if ($id == $this->user['id']) {
            $this->setFlash('error', 'You cannot delete your own account.');
            $this->redirect('/users');
            return;
        }
        
        $userModel = new User();
        $user = $userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/users');
            return;
        }
        
        if ($userModel->delete($id)) {
            $this->setFlash('success', 'User deleted successfully!');
        } else {
            $this->setFlash('error', 'User deletion failed.');
        }
        
        $this->redirect('/users');
    }

    public function profile(): void
    {
        $this->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'update_profile') {
                $this->updateProfile();
            } elseif ($action === 'change_password') {
                $this->changePassword();
            }
            
            return;
        }
        
        $this->render('users/profile', [
            'data' => [
                'name' => $this->user['name'],
                'email' => $this->user['email']
            ],
            'pageTitle' => 'My Profile'
        ]);
    }

    private function updateProfile(): void
    {
        $data = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? ''
        ];
        
        $errors = $this->validateInput($data, [
            'name' => 'required|min:2',
            'email' => 'required|email'
        ]);
        
        if (empty($errors)) {
            $userModel = new User();
            
            // Check if email already exists for another user
            $existingUser = $userModel->findByEmail($data['email']);
            if ($existingUser && $existingUser['id'] != $this->user['id']) {
                $errors['email'] = 'Email already exists';
            } else {
                if ($userModel->updateProfile($this->user['id'], $data)) {
                    // Update session data
                    $_SESSION['user']['name'] = $data['name'];
                    $_SESSION['user']['email'] = $data['email'];
                    
                    $this->setFlash('success', 'Profile updated successfully!');
                    $this->redirect('/users/profile');
                    return;
                } else {
                    $errors['general'] = 'Profile update failed. Please try again.';
                }
            }
        }
        
        $this->render('users/profile', [
            'errors' => $errors,
            'data' => $data,
            'pageTitle' => 'My Profile'
        ]);
    }

    private function changePassword(): void
    {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        $errors = $this->validateInput([
            'current_password' => $currentPassword,
            'new_password' => $newPassword,
            'confirm_password' => $confirmPassword
        ], [
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required'
        ]);
        
        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        if (empty($errors)) {
            $userModel = new User();
            
            if ($userModel->changePassword($this->user['id'], $currentPassword, $newPassword)) {
                $this->setFlash('success', 'Password changed successfully!');
                $this->redirect('/users/profile');
                return;
            } else {
                $errors['current_password'] = 'Current password is incorrect';
            }
        }
        
        $this->render('users/profile', [
            'errors' => $errors,
            'data' => [
                'name' => $this->user['name'],
                'email' => $this->user['email']
            ],
            'pageTitle' => 'My Profile'
        ]);
    }
} 