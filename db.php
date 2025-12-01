<?php
// Include auth for sessions
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$mysqli = new mysqli("localhost","2429470","z0nz1u","db2429470");
if ($mysqli->connect_errno) {
    error_log("Database connection failed");
    die("Connection error");
}

$mysqli->set_charset("utf8mb4");

// Enhanced input filtering function
function filterInput($data) {
    if (is_array($data)) {
        return array_map('filterInput', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// CAPTCHA validation function
function validateCaptcha($answer) {
    $expected = 7; // 3 + 4
    return intval($answer) === $expected;
}

// Helper function for safe queries
function safeQuery($mysqli, $sql, $params = []) {
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) return false;
    
    if (!empty($params)) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    return $stmt->get_result();
}
?>