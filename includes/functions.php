<?php
/**
 * Validate if input is an integer
 * @param string $input
 * @return bool
 */
function validateInteger($input) {
    return filter_var($input, FILTER_VALIDATE_INT) !== false;
}

/**
 * Double the number
 * @param int $number
 * @return int
 */
function doubleNumber($number) {
    return $number * 2;
}

/**
 * Square the number
 * @param int $number
 * @return int
 */
function squareNumber($number) {
    return $number * $number;
}

/**
 * Check if number is even or odd
 * @param int $number
 * @return string
 */
function checkEvenOdd($number) {
    return ($number % 2 == 0) ? 'even' : 'odd';
}

/**
 * Log operation to database
 * @param mysqli $conn
 * @param int $number
 * @param string $operation
 * @param string $result
 * @return bool
 */
function logOperation($conn, $number, $operation, $result) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    $stmt = $conn->prepare("INSERT INTO operations_history 
                           (user_input, operation_type, result, ip_address, user_agent) 
                           VALUES (?, ?, ?, ?, ?)");
    
    $stmt->bind_param("issss", $number, $operation, $result, $ip, $userAgent);
    
    return $stmt->execute();
}

/**
 * Get operation history
 * @param mysqli $conn
 * @param int $limit
 * @return array
 */
function getOperationHistory($conn, $limit = 10) {
    $stmt = $conn->prepare("SELECT * FROM operations_history 
                           ORDER BY created_at DESC 
                           LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $history = [];
    
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    
    return $history;
}

/**
 * Get total number of operations
 * @param mysqli $conn
 * @return int
 */
function getTotalOperations($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM operations_history");
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

/**
 * Get most used operation
 * @param mysqli $conn
 * @return string
 */
function getMostUsedOperation($conn) {
    $result = $conn->query("SELECT operation_type, COUNT(*) as count 
                           FROM operations_history 
                           GROUP BY operation_type 
                           ORDER BY count DESC 
                           LIMIT 1");
    
    if ($row = $result->fetch_assoc()) {
        return ucfirst(str_replace('_', ' ', $row['operation_type']));
    }
    
    return 'None';
}

/**
 * Get average number processed
 * @param mysqli $conn
 * @return float
 */
function getAverageNumber($conn) {
    $result = $conn->query("SELECT AVG(user_input) as average FROM operations_history");
    $row = $result->fetch_assoc();
    return number_format($row['average'] ?? 0, 2);
}

/**
 * Get largest number processed
 * @param mysqli $conn
 * @return int
 */
function getLargestNumber($conn) {
    $result = $conn->query("SELECT MAX(user_input) as max_num FROM operations_history");
    $row = $result->fetch_assoc();
    return $row['max_num'] ?? 0;
}

/**
 * Format time ago
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $time_diff = time() - $time;
    
    if ($time_diff < 60) {
        return 'just now';
    } elseif ($time_diff < 3600) {
        return floor($time_diff / 60) . ' minutes ago';
    } elseif ($time_diff < 86400) {
        return floor($time_diff / 3600) . ' hours ago';
    } else {
        return floor($time_diff / 86400) . ' days ago';
    }
}

/**
 * Sanitize input
 * @param string $input
 * @return string
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>