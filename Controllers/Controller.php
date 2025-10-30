<?php
// Controllers/Controller.php
namespace Controllers;

class Controller {
    
    protected function view($view, $data = []) {
        extract($data);
        $viewFile = BASE_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View not found: $view");
        }
    }
    
    protected function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit;
    }
    
    protected function redirectBack() {
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header("Location: " . $referer);
        exit;
    }
    
    protected function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            flash('error', 'Please login to continue');
            $this->redirect('/login');
        }
    }
    
    protected function checkRole($role) {
        $this->checkAuth();
        if ($_SESSION['role'] !== $role) {
            flash('error', 'Unauthorized access');
            $this->redirect('/login');
        }
    }
    
    protected function input($key, $default = null) {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
    
    protected function allInputs() {
        return array_merge($_GET, $_POST);
    }
    
    protected function validateCsrf() {
        if (!isset($_POST['csrf_token']) || !csrf_verify($_POST['csrf_token'])) {
            die('Invalid CSRF token. Please refresh the page and try again.');
        }
    }
    
    protected function generateCsrf() {
        return csrf_token();
    }
    
    protected function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $ruleArray = explode('|', $rule);
            
            foreach ($ruleArray as $r) {
                if ($r === 'required' && empty($data[$field])) {
                    $errors[$field] = ucfirst($field) . ' is required';
                    break;
                }
                
                if (strpos($r, 'min:') === 0) {
                    $min = (int) substr($r, 4);
                    if (strlen($data[$field]) < $min) {
                        $errors[$field] = ucfirst($field) . " must be at least {$min} characters";
                        break;
                    }
                }
                
                if (strpos($r, 'max:') === 0) {
                    $max = (int) substr($r, 4);
                    if (strlen($data[$field]) > $max) {
                        $errors[$field] = ucfirst($field) . " must not exceed {$max} characters";
                        break;
                    }
                }
                
                if ($r === 'email' && !empty($data[$field])) {
                    if (!filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                        $errors[$field] = 'Invalid email format';
                        break;
                    }
                }
                
                if ($r === 'numeric' && !empty($data[$field])) {
                    if (!is_numeric($data[$field])) {
                        $errors[$field] = ucfirst($field) . ' must be a number';
                        break;
                    }
                }
            }
        }
        
        return $errors;
    }
    
    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
