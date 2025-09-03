<?php

namespace Core;

abstract class Controller
{
    protected $db;
    protected $user;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->user = $this->getCurrentUser();
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = APP_ROOT . "/app/views/{$view}.php";
        
        if (!file_exists($viewPath)) {
            throw new \Exception("View {$view} not found");
        }
        
        ob_start();
        include $viewPath;
        $content = ob_get_clean();
        
        $this->renderLayout($content, $data);
    }

    protected function renderLayout(string $content, array $data = []): void
    {
        $layout = $this->getLayout();
        $layoutPath = APP_ROOT . "/app/views/layouts/{$layout}.php";
        
        if (!file_exists($layoutPath)) {
            throw new \Exception("Layout {$layout} not found");
        }
        
        include $layoutPath;
    }

    protected function getLayout(): string
    {
        if ($this->user && in_array($this->user['role'], ['admin', 'preparer'])) {
            return 'back';
        }
        return 'front';
    }

    protected function redirect(string $url): void
    {
        header("Location: " . $url);
        exit;
    }

    protected function json(array $data): void
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function requireAuth(): void
    {
        if (!$this->user) {
            $this->redirect('/auth/login');
        }
    }

    protected function requireRole(string $role): void
    {
        $this->requireAuth();
        
        if ($this->user['role'] !== $role) {
            $this->redirect('/');
        }
    }

    protected function requireRoles(array $roles): void
    {
        $this->requireAuth();
        
        if (!in_array($this->user['role'], $roles)) {
            $this->redirect('/');
        }
    }

    protected function getCurrentUser(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return $_SESSION['user'] ?? null;
    }

    protected function setFlash(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    protected function getFlash(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function validateInput(array $data, array $rules): array
    {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? '';
            
            if (strpos($rule, 'required') !== false && empty($value)) {
                $errors[$field] = ucfirst($field) . ' is required';
                continue;
            }
            
            if (!empty($value)) {
                if (strpos($rule, 'email') !== false && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = 'Invalid email format';
                }
                
                if (strpos($rule, 'numeric') !== false && !is_numeric($value)) {
                    $errors[$field] = ucfirst($field) . ' must be a number';
                }
                
                if (strpos($rule, 'integer') !== false && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $errors[$field] = ucfirst($field) . ' must be an integer';
                }
                
                if (strpos($rule, 'min:') !== false) {
                    preg_match('/min:(\d+)/', $rule, $matches);
                    $min = (int)$matches[1];
                    if (strpos($rule, 'numeric') !== false || strpos($rule, 'integer') !== false) {
                        // For numeric fields, check numeric minimum
                        if ((float)$value < $min) {
                            $errors[$field] = ucfirst($field) . " must be at least {$min}";
                        }
                    } else {
                        // For string fields, check length minimum
                        if (strlen($value) < $min) {
                            $errors[$field] = ucfirst($field) . " must be at least {$min} characters";
                        }
                    }
                }
            }
        }
        
        return $errors;
    }
} 