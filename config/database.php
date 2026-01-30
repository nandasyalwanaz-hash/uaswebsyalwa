<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'puskes');

// Koneksi Database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Koneksi database gagal: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Fungsi Helper
function executeQuery($query, $types = "", $params = []) {
    global $conn;
    
    if (empty($params)) {
        $result = $conn->query($query);
        return $result;
    }
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    if (!empty($types) && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    
    return $result;
}

function insertData($query, $types, $params) {
    global $conn;

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("PREPARE ERROR: " . $conn->error);
    }

    if (!$stmt->bind_param($types, ...$params)) {
        die("BIND ERROR: " . $stmt->error);
    }

    if (!$stmt->execute()) {
        die("EXECUTE ERROR: " . $stmt->error);
    }

    return true;
}


function updateData($query, $types, $params) {
    global $conn;
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param($types, ...$params);
    $success = $stmt->execute();
    $stmt->close();
    
    return $success;
}

function deleteData($query, $types, $params) {
    global $conn;
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param($types, ...$params);
    $success = $stmt->execute();
    $stmt->close();
    
    return $success;
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(strip_tags(trim($data)));
}
?>
