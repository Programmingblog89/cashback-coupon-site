<?php
// Models/Category.php
namespace Models;

class Category extends Model {
    protected $table = 'categories';
    
    public function getActive() {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY display_order ASC, name ASC";
        return $this->query($sql);
    }
    
    public function getBySlug($slug) {
        return $this->whereOne('slug', $slug);
    }
    
    public function getWithStoreCount() {
        $sql = "SELECT c.*, COUNT(s.id) as store_count 
                FROM {$this->table} c 
                LEFT JOIN stores s ON c.id = s.category_id AND s.is_active = 1 
                WHERE c.is_active = 1 
                GROUP BY c.id 
                ORDER BY c.display_order ASC";
        return $this->query($sql);
    }
}
