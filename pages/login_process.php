<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM master_user WHERE username = ?";
    $result = executeQuery($query, "s", [$username]);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['foto'] = $user['foto'];
            
            header('Location: ../index.php');
            exit;
        } else {
            $_SESSION['error'] = 'Username atau password salah!';
            header('Location: ../login.php');
            exit;
        }
    } else {
        $_SESSION['error'] = 'Username atau password salah!';
        header('Location: ../login.php');
        exit;
    }
} else {
    header('Location: ../login.php');
    exit;
}
?>
