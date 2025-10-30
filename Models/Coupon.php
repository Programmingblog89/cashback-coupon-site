<?php
// Models/Coupon.php
namespace Models;

class Coupon extends Model {
    protected $table = 'coupons';
    
    public function getAllWithStore() {
        $sql = "SELECT c.*, s.name as store_name, s.logo as store_logo 
                FROM {$this->table} c 
                LEFT JOIN stores s ON c.store_id = s.id 
                WHERE c.is_active = 1 AND (c.expiry_date IS NULL OR c.expiry_date > NOW())
                ORDER BY c.featured DESC, c.created_at DESC";
        return $this->query($sql);
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT c.*, s.name as store_name, s.logo as store_logo, s.slug as store_slug 
                FROM {$this->table} c 
                LEFT JOIN stores s ON c.store_id = s.id 
                WHERE c.slug = ? LIMIT 1";
        return $this->queryOne($sql, [$slug]);
    }
    
    public function getByStore($storeId, $limit = null) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE store_id = ? AND is_active = 1 
                AND (expiry_date IS NULL OR expiry_date > NOW())
                ORDER BY featured DESC, created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ?";
            return $this->query($sql, [$storeId, $limit]);
        }
        
        return $this->query($sql, [$storeId]);
    }
    
    public function getFeatured($limit = 10) {
        $sql = "SELECT c.*, s.name as store_name, s.logo as store_logo 
                FROM {$this->table} c 
                LEFT JOIN stores s ON c.store_id = s.id 
                WHERE c.is_active = 1 AND c.featured = 1 
                AND (c.expiry_date IS NULL OR c.expiry_date > NOW())
                ORDER BY c.created_at DESC 
                LIMIT ?";
        return $this->query($sql, [$limit]);
    }
    
    public function incrementUsed($couponId) {
        $sql = "UPDATE {$this->table} SET used_count = used_count + 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$couponId]);
    }
    
    public function incrementSuccess($couponId) {
        $sql = "UPDATE {$this->table} SET success_count = success_count + 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$couponId]);
    }
}
