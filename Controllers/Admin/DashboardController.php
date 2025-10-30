<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\User;
use Models\Store;
use Models\CashbackTransaction;
use Models\WithdrawalRequest;

class DashboardController extends Controller {
    private $userModel;
    private $storeModel;
    private $cashbackModel;
    private $withdrawalModel;
    
    public function __construct() {
        $this->checkRole('admin');
        $this->userModel = new User();
        $this->storeModel = new Store();
        $this->cashbackModel = new CashbackTransaction();
        $this->withdrawalModel = new WithdrawalRequest();
    }
    
    public function index() {
        $data = [
            'total_users' => $this->userModel->count(['role' => 'user']),
            'total_stores' => $this->storeModel->count(),
            'pending_cashback' => $this->cashbackModel->count(['status' => 'pending']),
            'pending_withdrawals' => $this->withdrawalModel->count(['status' => 'pending']),
            'recent_transactions' => $this->cashbackModel->paginate(1, 10),
            'recent_withdrawals' => $this->withdrawalModel->getPendingRequests(),
        ];
        
        $this->view('admin.dashboard.index', $data);
    }
}
