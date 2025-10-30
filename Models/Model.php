<?php
// Models/Model.php
namespace Models;

use PDO;

class Model {
    protected $db;
    protected $table;
    
    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }
    
    public function all($orderBy = 'id', $order = 'DESC') {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$orderBy} {$order}");
        return $stmt->fetchAll();
    }
    
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function where($column, $value) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE $column = ?");
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }
    
    public function whereOne($column, $value) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE $column = ? LIMIT 1");
        $stmt->execute([$value]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));
        
        return $this->db->lastInsertId();
    }
    
    public function update($id, $data) {
        $set = implode(', ', array_map(fn($key) => "$key = ?", array_keys($data)));
        $sql = "UPDATE {$this->table} SET $set WHERE id = ?";
        
        $values = array_values($data);
        $values[] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function count($where = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        
        if (!empty($where)) {
            $conditions = implode(' AND ', array_map(fn($key) => "$key = ?", array_keys($where)));
            $sql .= " WHERE $conditions";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(array_values($where));
        } else {
            $stmt = $this->db->query($sql);
        }
        
        $result = $stmt->fetch();
        return $result['count'];
    }
    
    public function paginate($page = 1, $perPage = 20, $where = []) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($where)) {
            $conditions = implode(' AND ', array_map(fn($key) => "$key = ?", array_keys($where)));
            $sql .= " WHERE $conditions";
        }
        
        $sql .= " ORDER BY id DESC LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        
        $params = !empty($where) ? array_values($where) : [];
        $params[] = $perPage;
        $params[] = $offset;
        
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function query($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function queryOne($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
}
