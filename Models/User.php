<?php
// Models/User.php
namespace Models;

class User extends Model {
    protected $table = 'users';
    
    public function authenticate($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ? AND status = 'active' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Update last login
            $this->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
            return $user;
        }
        
        return false;
    }
    
    public function register($data) {
        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Generate referral code
        $userId = $this->create($data);
        $referralCode = generateReferralCode($userId);
        $this->update($userId, ['referral_code' => $referralCode]);
        
        return $userId;
    }
    
    public function updateWalletBalance($userId, $amount, $type = 'add') {
        $user = $this->find($userId);
        if (!$user) return false;
        
        $newBalance = $type === 'add' 
            ? $user['wallet_balance'] + $amount 
            : $user['wallet_balance'] - $amount;
        
        return $this->update($userId, ['wallet_balance' => $newBalance]);
    }
    
    public function getUserStats($userId) {
        $sql = "SELECT 
                    u.wallet_balance,
                    u.total_cashback_earned,
                    u.total_withdrawn,
                    COUNT(DISTINCT ct.id) as total_transactions,
                    COUNT(DISTINCT c.id) as total_clicks,
                    COUNT(DISTINCT r.id) as total_referrals
                FROM users u
                LEFT JOIN cashback_transactions ct ON u.id = ct.user_id
                LEFT JOIN clicks c ON u.id = c.user_id
                LEFT JOIN referrals r ON u.id = r.referrer_id
                WHERE u.id = ?
                GROUP BY u.id";
        
        return $this->queryOne($sql, [$userId]);
    }
    
    public function getByReferralCode($code) {
        return $this->whereOne('referral_code', $code);
    }
    
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result['count'] > 0;
    }
}
