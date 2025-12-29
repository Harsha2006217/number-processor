-- Create database
CREATE DATABASE IF NOT EXISTS number_processor_db 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE number_processor_db;

-- Create operations history table
CREATE TABLE IF NOT EXISTS operations_history (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_input INT(11) NOT NULL,
    operation_type VARCHAR(50) NOT NULL,
    result VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent TEXT,
    INDEX idx_created_at (created_at),
    INDEX idx_operation_type (operation_type),
    INDEX idx_user_input (user_input)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create users table (for future enhancements)
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create statistics table (optional, for caching)
CREATE TABLE IF NOT EXISTS statistics_cache (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    stat_key VARCHAR(100) UNIQUE NOT NULL,
    stat_value VARCHAR(255) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_stat_key (stat_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data for testing
INSERT INTO operations_history (user_input, operation_type, result, ip_address) VALUES
(42, 'double', 'Double of 42 is 84', '127.0.0.1'),
(100, 'square', 'Square of 100 is 10000', '127.0.0.1'),
(7, 'even_odd_check', 'The number 7 is odd', '127.0.0.1'),
(24, 'double', 'Double of 24 is 48', '127.0.0.1'),
(15, 'square', 'Square of 15 is 225', '127.0.0.1');

-- Create view for recent operations
CREATE VIEW recent_operations AS
SELECT 
    user_input,
    operation_type,
    result,
    created_at,
    TIMESTAMPDIFF(MINUTE, created_at, NOW()) as minutes_ago
FROM operations_history
ORDER BY created_at DESC
LIMIT 100;

-- Create stored procedure for clearing old records
DELIMITER //
CREATE PROCEDURE ClearOldRecords(IN days_old INT)
BEGIN
    DELETE FROM operations_history 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL days_old DAY);
END //
DELIMITER ;

-- Create trigger for statistics update (example)
DELIMITER //
CREATE TRIGGER after_operation_insert
AFTER INSERT ON operations_history
FOR EACH ROW
BEGIN
    -- Update statistics cache
    INSERT INTO statistics_cache (stat_key, stat_value)
    VALUES ('total_operations', (SELECT COUNT(*) FROM operations_history))
    ON DUPLICATE KEY UPDATE stat_value = VALUES(stat_value);
END //
DELIMITER ;

-- Create index for better performance
CREATE INDEX idx_composite ON operations_history(user_input, operation_type, created_at);

-- Add comments
ALTER TABLE operations_history 
COMMENT = 'Stores all number processing operations';

ALTER TABLE users 
COMMENT = 'User accounts for future authentication';

ALTER TABLE statistics_cache 
COMMENT = 'Cached statistics for better performance';