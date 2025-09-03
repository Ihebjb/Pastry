<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $errors = $this->validateInput($_POST, [
                'email' => 'required|email',
                'password' => 'required|min:6'
            ]);
            
            if (empty($errors)) {
                $userModel = new User();
                $user = $userModel->findByEmail($email);
                
                if ($user && $userModel->verifyPassword($password, $user['password'])) {
                    // Start session and store user data
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    
                    $_SESSION['user'] = [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ];
                    
                    $this->setFlash('success', 'Welcome back, ' . $user['name'] . '!');
                    
                    // Redirect based on role
                    switch ($user['role']) {
                        case 'admin':
                            $this->redirect('/admin');
                            break;
                        case 'preparer':
                            $this->redirect('/dashboard');
                            break;
                        default:
                            $this->redirect('/dashboard');
                            break;
                    }
                } else {
                    $errors['auth'] = 'Invalid email or password';
                }
            }
            
            if (!empty($errors)) {
                $this->render('auth/login', [
                    'errors' => $errors,
                    'email' => $email
                ]);
                return;
            }
        }
        
        $this->render('auth/login');
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'password_confirm' => $_POST['password_confirm'] ?? ''
            ];
            
            $errors = $this->validateInput($data, [
                'name' => 'required|min:2',
                'email' => 'required|email',
                'password' => 'required|min:6'
            ]);
            
            // Additional validation
            if ($data['password'] !== $data['password_confirm']) {
                $errors['password_confirm'] = 'Passwords do not match';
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
                            'role' => 'client' // Default role
                        ]);
                        
                        $this->setFlash('success', 'Registration successful! Please log in.');
                        $this->redirect('/auth/login');
                        return;
                    } catch (\Exception $e) {
                        $errors['general'] = 'Registration failed. Please try again.';
                    }
                }
            }
            
            if (!empty($errors)) {
                $this->render('auth/register', [
                    'errors' => $errors,
                    'data' => $data
                ]);
                return;
            }
        }
        
        $this->render('auth/register');
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Clear session
        session_unset();
        session_destroy();
        
        $this->setFlash('success', 'You have been logged out successfully.');
        $this->redirect('/');
    }

    public function profile(): void
    {
        $this->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            
            if (!empty($errors)) {
                $this->render('users/profile', [
                    'errors' => $errors,
                    'data' => $data
                ]);
                return;
            }
        }
        
        $this->render('users/profile', [
            'data' => [
                'name' => $this->user['name'],
                'email' => $this->user['email']
            ]
        ]);
    }

    public function forgotPassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            
            $errors = $this->validateInput($_POST, [
                'email' => 'required|email'
            ]);
            
            if (empty($errors)) {
                $userModel = new User();
                $user = $userModel->findByEmail($email);
                
                if ($user) {
                    // Generate reset token
                    $token = bin2hex(random_bytes(32));
                    $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
                    
                    // Store reset token in database
                    $this->storePasswordResetToken($email, $token, $expiresAt);
                    
                    // Send reset email (in a real app, you'd use a proper email service)
                    $this->sendPasswordResetEmail($email, $token);
                    
                    $this->setFlash('success', 'Password reset instructions have been sent to your email.');
                    $this->redirect('/auth/login');
                    return;
                } else {
                    $errors['email'] = 'No account found with this email address.';
                }
            }
            
            if (!empty($errors)) {
                $this->render('auth/forgot-password', [
                    'errors' => $errors,
                    'email' => $email
                ]);
                return;
            }
        }
        
        $this->render('auth/forgot-password');
    }

    public function resetPassword(): void
    {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $this->setFlash('error', 'Invalid reset token.');
            $this->redirect('/auth/login');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';
            
            $errors = $this->validateInput($_POST, [
                'password' => 'required|min:6'
            ]);
            
            if ($password !== $password_confirm) {
                $errors['password_confirm'] = 'Passwords do not match';
            }
            
            if (empty($errors)) {
                if ($this->resetPasswordWithToken($token, $password)) {
                    $this->setFlash('success', 'Your password has been reset successfully. Please log in.');
                    $this->redirect('/auth/login');
                    return;
                } else {
                    $errors['general'] = 'Password reset failed. The token may be expired or invalid.';
                }
            }
            
            if (!empty($errors)) {
                $this->render('auth/reset-password', [
                    'errors' => $errors,
                    'token' => $token
                ]);
                return;
            }
        }
        
        $this->render('auth/reset-password', ['token' => $token]);
    }

    private function storePasswordResetToken(string $email, string $token, string $expiresAt): bool
    {
        $sql = "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE token = ?, expires_at = ?";
        
        $db = \Core\Database::getInstance();
        try {
            $db->query($sql, [$email, $token, $expiresAt, $token, $expiresAt]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function sendPasswordResetEmail(string $email, string $token): void
    {
        try {
            $emailService = new \Core\EmailService();
            
            // Get user name for personalization
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            $userName = $user ? $user['name'] : '';
            
            // Send the password reset email
            $emailSent = $emailService->sendPasswordResetEmail($email, $token, $userName);
            
            if (!$emailSent) {
                error_log("Failed to send password reset email to: {$email}");
            }
        } catch (\Exception $e) {
            error_log("Error sending password reset email: " . $e->getMessage());
        }
    }

    private function resetPasswordWithToken(string $token, string $newPassword): bool
    {
        $db = \Core\Database::getInstance();
        
        // Find valid reset token
        $sql = "SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()";
        $result = $db->fetch($sql, [$token]);
        
        if (!$result) {
            return false;
        }
        
        $email = $result['email'];
        
        // Update user password
        $userModel = new User();
        $user = $userModel->findByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        if ($userModel->update($user['id'], ['password' => $newPassword])) {
            // Delete used token
            $db->query("DELETE FROM password_resets WHERE token = ?", [$token]);
            return true;
        }
        
        return false;
    }
} 