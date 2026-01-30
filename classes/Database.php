<?php
require_once __DIR__ . '/../config/database.php';

class Database {
    private $conn;
    
    public function __construct() {
        $this->conn = getConnection();
    }
    
    public function getConn() {
        return $this->conn;
    }
    
    public function query($sql) {
        return $this->conn->query($sql);
    }
    
    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }
    
    public function escape($str) {
        return $this->conn->real_escape_string($str);
    }
    
    public function lastInsertId() {
        return $this->conn->insert_id;
    }
}
