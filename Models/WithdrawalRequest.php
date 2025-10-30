<?php
// Models/WithdrawalRequest.php
namespace Models;

class WithdrawalRequest extends Model {
    protected $table = 'withdrawal_requests';
    
    public function getUserRequests($userId) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC";
        return $this->query($sql, [$userId]);
    }
    
    public function getPendingRequests() {
        $sql = "SELECT wr.*, u.name as user_name, u.email, u.wallet_balance 
                FROM {$this->table} wr 
                LEFT JOIN users u ON wr.user_id = u.id 
                WHERE wr.status = 'pending' 
                ORDER BY wr.created_at ASC";
        return $this->query($sql);
    }
    
    public function updateStatus($id, $status, $adminNotes = null, $transactionId = null) {
        $data = [
            'status' => $status,
            'processed_date' => date('Y-m-d H:i:s')
        ];
        
        if ($adminNotes) {
            $data['admin_notes'] = $adminNotes;
        }
        
        if ($transactionId) {
            $data['transaction_id'] = $transactionId;
        }
        
        return $this->update($id, $data);
    }
}
