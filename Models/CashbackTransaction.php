<?php
// Models/CashbackTransaction.php
namespace Models;

class CashbackTransaction extends Model {
    protected $table = 'cashback_transactions';
    
    public function getUserTransactions($userId) {
        $sql = "SELECT ct.*, s.name as store_name, s.logo as store_logo 
                FROM {$this->table} ct 
                LEFT JOIN stores s ON ct.store_id = s.id 
                WHERE ct.user_id = ? 
                ORDER BY ct.created_at DESC";
        return $this->query($sql, [$userId]);
    }
    
    public function getPendingTransactions() {
        $sql = "SELECT ct.*, s.name as store_name, u.name as user_name, u.email 
                FROM {$this->table} ct 
                LEFT JOIN stores s ON ct.store_id = s.id 
                LEFT JOIN users u ON ct.user_id = u.id 
                WHERE ct.status = 'pending' 
                ORDER BY ct.created_at DESC";
        return $this->query($sql);
    }
    
    public function getUserStats($userId) {
        $sql = "SELECT 
                    COUNT(*) as total_transactions,
                    SUM(CASE WHEN status = 'pending' THEN user_cashback ELSE 0 END) as pending_cashback,
                    SUM(CASE WHEN status = 'confirmed' THEN user_cashback ELSE 0 END) as confirmed_cashback,
                    SUM(CASE WHEN status = 'approved' THEN user_cashback ELSE 0 END) as approved_cashback,
                    SUM(CASE WHEN status = 'paid' THEN user_cashback ELSE 0 END) as paid_cashback
                FROM {$this->table} 
                WHERE user_id = ?";
        return $this->queryOne($sql, [$userId]);
    }
    
    public function updateStatus($id, $status, $notes = null) {
        $data = ['status' => $status];
        
        if ($status === 'confirmed') {
            $data['confirmation_date'] = date('Y-m-d H:i:s');
        } elseif ($status === 'approved') {
            $data['approval_date'] = date('Y-m-d H:i:s');
        } elseif ($status === 'paid') {
            $data['payment_date'] = date('Y-m-d H:i:s');
        }
        
        if ($notes) {
            $data['notes'] = $notes;
        }
        
        return $this->update($id, $data);
    }
}
