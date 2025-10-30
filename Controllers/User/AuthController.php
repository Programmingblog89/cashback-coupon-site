<?php
namespace Controllers\User;

use Controllers\Controller;
use Models\User;

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function showLogin() {
        if (isAuth()) {
            $this->redirect('/dashboard');
        }
        $this->view('user.auth.login', ['csrf_token' => $this->generateCsrf()]);
    }
    
    public function login() {
        $this->validateCsrf();
        
        $email = sanitize($this->input('email'));
        $password = $this->input('password');
        
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user && $user['role'] === 'user') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            logActivity($user['id'], 'login', 'User logged in');
            
            flash('success', 'Welcome back, ' . $user['name']);
            $this->redirect('/dashboard');
        }
        
        flash('error', 'Invalid credentials');
        $this->redirect('/login');
    }
    
    public function showRegister() {
        if (isAuth()) {
            $this->redirect('/dashboard');
        }
        $this->view('user.auth.register', ['csrf_token' => $this->generateCsrf()]);
    }
    
    public function register() {
        $this->validateCsrf();
        
        $data = [
            'name' => sanitize($this->input('name')),
            'email' => sanitize($this->input('email')),
            'mobile' => sanitize($this->input('mobile')),
            'password' => $this->input('password'),
            'referred_by' => null,
        ];
        
        // Validation
        $errors = $this->validate($data, [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect('/register');
        }
        
        // Check if email exists
        if ($this->userModel->emailExists($data['email'])) {
            flash('error', 'Email already registered');
            $this->redirect('/register');
        }
        
        // Check referral code
        $referralCode = $this->input('referral_code');
        if ($referralCode) {
            $referrer = $this->userModel->getByReferralCode($referralCode);
            if ($referrer) {
                $data['referred_by'] = $referrer['id'];
            }
        }
        
        // Register user
        $userId = $this->userModel->register($data);
        
        if ($userId) {
            logActivity($userId, 'register', 'New user registered');
            flash('success', 'Registration successful! Please login.');
            $this->redirect('/login');
        }
        
        flash('error', 'Registration failed. Please try again.');
        $this->redirect('/register');
    }
    
    public function logout() {
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId) {
            logActivity($userId, 'logout', 'User logged out');
        }
        
        session_destroy();
        $this->redirect('/');
    }
}
