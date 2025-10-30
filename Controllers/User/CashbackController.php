<?php
namespace Controllers\User;

use Controllers\Controller;
use Models\CashbackTransaction;

class CashbackController extends Controller {
    private $cashbackModel;
    
    public function __construct() {
        $this->checkAuth();
        $this->cashbackModel = new CashbackTransaction();
    }
    
    public function index() {
        $userId = $_SESSION['user_id'];
        $transactions = $this->cashbackModel->getUserTransactions($userId);
        $stats = $this->cashbackModel->getUserStats($userId);
        
        $this->view('user.cashback.index', [
            'transactions' => $transactions,
            'stats' => $stats
        ]);
    }
    
    public function show($id) {
        $transaction = $this->cashbackModel->find($id);
        
        if (!$transaction || $transaction['user_id'] != $_SESSION['user_id']) {
            flash('error', 'Transaction not found');
            $this->redirect('/my-cashback');
        }
        
        $this->view('user.cashback.show', ['transaction' => $transaction]);
    }
}
