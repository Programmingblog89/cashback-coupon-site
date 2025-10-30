<?php
namespace Controllers\User;

use Controllers\Controller;
use Models\WithdrawalRequest;
use Models\User;

class WithdrawalController extends Controller {
    private $withdrawalModel;
    private $userModel;
    
    public function __construct() {
        $this->checkAuth();
        $this->withdrawalModel = new WithdrawalRequest();
        $this->userModel = new User();
    }
    
    public function index() {
        $userId = $_SESSION['user_id'];
        $requests = $this->withdrawalModel->getUserRequests($userId);
        
        $this->view('user.withdrawals.index', ['requests' => $requests]);
    }
    
    public function create() {
        $user = $this->userModel->find($_SESSION['user_id']);
        $minWithdrawal = config('cashback.minimum_withdrawal', 500);
        
        $this->view('user.withdrawals.create', [
            'user' => $user,
            'min_withdrawal' => $minWithdrawal,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function store() {
        $this->validateCsrf();
        
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->find($userId);
        
        $amount = $this->input('amount');
        $minWithdrawal = config('cashback.minimum_withdrawal', 500);
        
        // Validation
        if ($amount < $minWithdrawal) {
            flash('error', "Minimum withdrawal amount is " . formatPrice($minWithdrawal));
            $this->redirectBack();
        }
        
        if ($amount > $user['wallet_balance']) {
            flash('error', 'Insufficient balance');
            $this->redirectBack();
        }
        
        $data = [
            'user_id' => $userId,
            'amount' => $amount,
            'withdrawal_method' => $this->input('withdrawal_method'),
            'account_details' => json_encode([
                'account_holder' => $this->input('account_holder'),
                'account_number' => $this->input('account_number'),
                'ifsc_code' => $this->input('ifsc_code'),
                'upi_id' => $this->input('upi_id'),
            ]),
            'status' => 'pending',
        ];
        
        $requestId = $this->withdrawalModel->create($data);
        
        if ($requestId) {
            // Deduct from wallet
            $this->userModel->updateWalletBalance($userId, $amount, 'subtract');
            
            logActivity($userId, 'withdrawal_requested', "Withdrawal request #{$requestId} for " . formatPrice($amount));
            flash('success', 'Withdrawal request submitted successfully');
            $this->redirect('/withdrawals');
        }
        
        flash('error', 'Failed to submit withdrawal request');
        $this->redirectBack();
    }
}
