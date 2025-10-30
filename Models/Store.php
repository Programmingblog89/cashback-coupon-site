<?php
// Models/Store.php
namespace Models;

class Store extends Model {
    protected $table = 'stores';
    
    public function getAllWithCategory() {
        $sql = "SELECT s.*, c.name as category_name 
                FROM {$this->table} s 
                LEFT JOIN categories c ON s.category_id = c.id 
                WHERE s.is_active = 1 
                ORDER BY s.featured DESC, s.name ASC";
        return $this->query($sql);
    }
    
    public function getBySlug($slug) {
        return $this->whereOne('slug', $slug);
    }
    
    public function getFeatured($limit = 10) {
        $sql = "SELECT s.*, c.name as category_name 
                FROM {$this->table} s 
                LEFT JOIN categories c ON s.category_id = c.id 
                WHERE s.is_active = 1 AND s.featured = 1 
                ORDER BY s.total_orders DESC 
                LIMIT ?";
        return $this->query($sql, [$limit]);
    }
    
    public function getTrending($limit = 10) {
        $sql = "SELECT s.*, c.name as category_name 
                FROM {$this->table} s 
                LEFT JOIN categories c ON s.category_id = c.id 
                WHERE s.is_active = 1 AND s.trending = 1 
                ORDER BY s.total_clicks DESC 
                LIMIT ?";
        return $this->query($sql, [$limit]);
    }
    
    public function getByCategory($categoryId, $limit = null) {
        $sql = "SELECT s.* FROM {$this->table} s 
                WHERE s.is_active = 1 AND s.category_id = ? 
                ORDER BY s.featured DESC, s.name ASC";
        
        if ($limit) {
            $sql .= " LIMIT ?";
            return $this->query($sql, [$categoryId, $limit]);
        }
        
        return $this->query($sql, [$categoryId]);
    }
    
    public function search($keyword) {
        $sql = "SELECT s.*, c.name as category_name 
                FROM {$this->table} s 
                LEFT JOIN categories c ON s.category_id = c.id 
                WHERE s.is_active = 1 
                AND (s.name LIKE ? OR s.description LIKE ?) 
                ORDER BY s.featured DESC, s.name ASC";
        
        $searchTerm = "%{$keyword}%";
        return $this->query($sql, [$searchTerm, $searchTerm]);
    }
    
    public function incrementClicks($storeId) {
        $sql = "UPDATE {$this->table} SET total_clicks = total_clicks + 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$storeId]);
    }
    
    public function incrementOrders($storeId) {
        $sql = "UPDATE {$this->table} SET total_orders = total_orders + 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$storeId]);
    }
    
    public function getStoreStats($storeId) {
        $sql = "SELECT 
                    COUNT(DISTINCT c.id) as total_clicks,
                    COUNT(DISTINCT ct.id) as total_transactions,
                    SUM(ct.order_amount) as total_sales,
                    AVG(ct.cashback_percentage) as avg_cashback
                FROM stores s
                LEFT JOIN clicks c ON s.id = c.store_id
                LEFT JOIN cashback_transactions ct ON s.id = ct.store_id
                WHERE s.id = ?
                GROUP BY s.id";
        
        return $this->queryOne($sql, [$storeId]);
    }
}
