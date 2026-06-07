<?php
require_once __DIR__ . "/../config/database.php";
class Database {
    private static $instance = null;
    private $conn;
    private function __construct() {
        $this->conn = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );
        if ($this->conn->connect_error) {
            die("Database Connection Failed");
        }
    }
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    public function getConnection() {
        return $this->conn;
    }
}