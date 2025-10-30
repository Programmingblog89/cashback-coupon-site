<?php
namespace Controllers\User;

use Controllers\Controller;
use Models\User;
use Models\CashbackTransaction;

class DashboardController extends Controller {
    private $userModel;
    private $cashbackModel;
    
    public function __construct() {
        $this->checkAuth();
        $this->userModel = new User();
        $this->cashbackModel = new CashbackTransaction();
    }
    
    public function index() {
        $userId = $_SESSION['user_id'];
        
        $userStats = $this->userModel->getUserStats($userId);
        $cashbackStats = $this->cashbackModel->getUserStats($userId);
        $recentTransactions = $this->cashbackModel->getUserTransactions($userId);
        
        $this->view('user.dashboard.index', [
            'user_stats' => $userStats,
            'cashback_stats' => $cashbackStats,
            'recent_transactions' => array_slice($recentTransactions, 0, 5)
        ]);
    }
}
