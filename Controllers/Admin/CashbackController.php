<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\CashbackTransaction;
use Models\User;

class CashbackController extends Controller {
    private $cashbackModel;
    private $userModel;
    
    public function __construct() {
        $this->checkRole('admin');
        $this->cashbackModel = new CashbackTransaction();
        $this->userModel = new User();
    }
    
    public function index() {
        $status = $this->input('status', 'all');
        
        if ($status === 'all') {
            $transactions = $this->cashbackModel->all();
        } else {
            $transactions = $this->cashbackModel->where('status', $status);
        }
        
        $this->view('admin.cashback.index', [
            'transactions' => $transactions,
            'current_status' => $status
        ]);
    }
    
    public function updateStatus($id) {
        $this->validateCsrf();
        
        $status = $this->input('status');
        $notes = $this->input('notes');
        
        $transaction = $this->cashbackModel->find($id);
        
        if (!$transaction) {
            flash('error', 'Transaction not found');
            $this->redirectBack();
        }
        
        // Update transaction status
        $this->cashbackModel->updateStatus($id, $status, $notes);
        
        // If approved, credit to user wallet
        if ($status === 'approved') {
            $this->userModel->updateWalletBalance(
                $transaction['user_id'], 
                $transaction['user_cashback'], 
                'add'
            );
            
            logActivity($_SESSION['user_id'], 'cashback_approved', "Transaction #{$id} approved and credited");
        }
        
        flash('success', 'Cashback status updated successfully');
        $this->redirectBack();
    }
}
