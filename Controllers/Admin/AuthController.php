<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\User;

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function showLogin() {
        if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
            $this->redirect('/admin/dashboard');
        }
        $this->view('admin.auth.login', ['csrf_token' => $this->generateCsrf()]);
    }
    
    public function login() {
        $this->validateCsrf();
        
        $email = sanitize($this->input('email'));
        $password = $this->input('password');
        
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user && $user['role'] === 'admin') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            logActivity($user['id'], 'admin_login', 'Admin logged in');
            
            flash('success', 'Welcome back, ' . $user['name']);
            $this->redirect('/admin/dashboard');
        }
        
        flash('error', 'Invalid admin credentials');
        $this->redirect('/auth/login');
    }
    
    public function logout() {
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId) {
            logActivity($userId, 'admin_logout', 'Admin logged out');
        }
        
        session_destroy();
        $this->redirect('/auth/login');
    }
}
