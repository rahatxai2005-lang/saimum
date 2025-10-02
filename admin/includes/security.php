<?php
/**
 * Security functions for the admin panel
 */

/**
 * Verify CSRF token
 */
function verifyCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        echo json_encode(['error' => 'Invalid CSRF token']);
        exit;
    }
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    // Remove HTML tags and special characters
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    
    return $data;
}

/**
 * Validate and sanitize email
 */
function validateAndSanitizeEmail($email) {
    $email = sanitizeInput($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format");
    }
    return $email;
}

/**
 * Validate phone number
 */
function validatePhone($phone) {
    // Remove any non-digit characters
    $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($cleanPhone) < 10 || strlen($cleanPhone) > 15) {
        throw new Exception("Invalid phone number format");
    }
    return $cleanPhone;
}

/**
 * Rate limiting function
 */
function checkRateLimit($key, $maxRequests = 10, $timeWindow = 60) {
    if (!isset($_SESSION['rate_limits'])) {
        $_SESSION['rate_limits'] = [];
    }
    
    $now = time();
    if (!isset($_SESSION['rate_limits'][$key])) {
        $_SESSION['rate_limits'][$key] = [
            'count' => 1,
            'timestamp' => $now
        ];
        return true;
    }
    
    // Reset counter if time window has passed
    if ($now - $_SESSION['rate_limits'][$key]['timestamp'] > $timeWindow) {
        $_SESSION['rate_limits'][$key] = [
            'count' => 1,
            'timestamp' => $now
        ];
        return true;
    }
    
    // Check if request limit exceeded
    if ($_SESSION['rate_limits'][$key]['count'] >= $maxRequests) {
        return false;
    }
    
    // Increment counter
    $_SESSION['rate_limits'][$key]['count']++;
    return true;
}

/**
 * Log security events
 */
function logSecurityEvent($event, $details = '') {
    $logFile = __DIR__ . '/../../storage/logs/security.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    $logEntry = "[{$timestamp}] {$event} - IP: {$ip} - User Agent: {$userAgent} - Details: {$details}\n";
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}