<?php
// Models/Deal.php
namespace Models;

class Deal extends Model {
    protected $table = 'deals';
    
    public function getAllWithStore() {
        $sql = "SELECT d.*, s.name as store_name, s.logo as store_logo 
                FROM {$this->table} d 
                LEFT JOIN stores s ON d.store_id = s.id 
                WHERE d.is_active = 1 
                AND (d.start_date IS NULL OR d.start_date <= NOW())
                AND (d.end_date IS NULL OR d.end_date > NOW())
                ORDER BY d.featured DESC, d.hot_deal DESC, d.created_at DESC";
        return $this->query($sql);
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT d.*, s.name as store_name, s.logo as store_logo, s.slug as store_slug 
                FROM {$this->table} d 
                LEFT JOIN stores s ON d.store_id = s.id 
                WHERE d.slug = ? LIMIT 1";
        return $this->queryOne($sql, [$slug]);
    }
    
    public function getByStore($storeId, $limit = null) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE store_id = ? AND is_active = 1 
                AND (start_date IS NULL OR start_date <= NOW())
                AND (end_date IS NULL OR end_date > NOW())
                ORDER BY featured DESC, hot_deal DESC, created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ?";
            return $this->query($sql, [$storeId, $limit]);
        }
        
        return $this->query($sql, [$storeId]);
    }
    
    public function getHotDeals($limit = 10) {
        $sql = "SELECT d.*, s.name as store_name, s.logo as store_logo 
                FROM {$this->table} d 
                LEFT JOIN stores s ON d.store_id = s.id 
                WHERE d.is_active = 1 AND d.hot_deal = 1 
                AND (d.end_date IS NULL OR d.end_date > NOW())
                ORDER BY d.created_at DESC 
                LIMIT ?";
        return $this->query($sql, [$limit]);
    }
    
    public function incrementClicks($dealId) {
        $sql = "UPDATE {$this->table} SET total_clicks = total_clicks + 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$dealId]);
    }
}
