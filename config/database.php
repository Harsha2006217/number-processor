<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'number_processor_db');

class Database {
    private $connection;
    
    public function __construct() {
        $this->connect();
    }
    
    private function connect() {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->connection->connect_error) {
                throw new Exception("Connection failed: " . $this->connection->connect_error);
            }
            
            // Set charset to UTF-8
            $this->connection->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}

// Create database if not exists
function createDatabase() {
    $temp_conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($temp_conn->connect_error) {
        die("Connection failed: " . $temp_conn->connect_error);
    }
    
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " 
            CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    
    if ($temp_conn->query($sql) === TRUE) {
        // Use the database
        $temp_conn->select_db(DB_NAME);
        
        // Create operations_history table
        $table_sql = "CREATE TABLE IF NOT EXISTS operations_history (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            user_input INT(11) NOT NULL,
            operation_type VARCHAR(50) NOT NULL,
            result VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            ip_address VARCHAR(45),
            user_agent TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($temp_conn->query($table_sql) === FALSE) {
            die("Error creating table: " . $temp_conn->error);
        }
        
        // Create users table for future enhancements
        $users_sql = "CREATE TABLE IF NOT EXISTS users (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $temp_conn->query($users_sql);
        
    } else {
        die("Error creating database: " . $temp_conn->error);
    }
    
    $temp_conn->close();
}

// Initialize database
createDatabase();
?>