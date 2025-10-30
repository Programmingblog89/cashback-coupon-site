<?php
// Models/Click.php
namespace Models;

class Click extends Model {
    protected $table = 'clicks';
    
    public function trackClick($data) {
        $data['ip_address'] = $_SERVER['REMOTE_ADDR'];
        $data['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
        $data['referrer'] = $_SERVER['HTTP_REFERER'] ?? null;
        
        return $this->create($data);
    }
    
    public function getClickStats($days = 30) {
        $sql = "SELECT DATE(created_at) as date, COUNT(*) as clicks 
                FROM {$this->table} 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY) 
                GROUP BY DATE(created_at) 
                ORDER BY date DESC";
        return $this->query($sql, [$days]);
    }
}
