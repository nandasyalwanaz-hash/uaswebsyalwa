<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

$user_id = $_SESSION['user_id'];
$user = executeQuery("SELECT * FROM master_user WHERE id_user=?", "i", [$user_id])->fetch_assoc();

if (isset($_POST['update_profile'])) {
    $nama = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    $telepon = sanitize($_POST['telepon']);
    $alamat = sanitize($_POST['alamat']);
    
    updateData("UPDATE master_user SET nama_lengkap=?, email=?, telepon=?, alamat=? WHERE id_user=?", 
               "ssssi", [$nama, $email, $telepon, $alamat, $user_id]);
    $_SESSION['success'] = 'Profil berhasil diupdate!';
    $_SESSION['nama_lengkap'] = $nama;
    header('Location: ?page=profile');
    exit;
}

if (isset($_POST['change_password'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    
    if (password_verify($old_pass, $user['password'])) {
        if ($new_pass === $confirm_pass) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            updateData("UPDATE master_user SET password=? WHERE id_user=?", "si", [$hashed, $user_id]);
            $_SESSION['success'] = 'Password berhasil diubah!';
        } else {
            $_SESSION['error'] = 'Password baru tidak cocok!';
        }
    } else {
        $_SESSION['error'] = 'Password lama salah!';
    }
    header('Location: ?page=profile');
    exit;
}
?>
<!DOCTYPE html>
<html><head><title>Profile</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?>
<div class="main-content"><div class="content-header"><h1>Profile Pengguna</h1></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success']; unset($_SESSION['success']);?></div><?php endif;?>
<?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error']; unset($_SESSION['error']);?></div><?php endif;?>
<div class="card"><div class="card-header"><h3 class="card-title">Informasi Profile</h3></div>
<div class="card-body"><form method="POST">
<div class="form-group"><label>Username</label><input type="text" class="form-control" value="<?=htmlspecialchars($user['username'])?>" disabled></div>
<div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" value="<?=htmlspecialchars($user['nama_lengkap'])?>" required></div>
<div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?=htmlspecialchars($user['email'])?>"></div>
<div class="form-group"><label>Telepon</label><input type="text" name="telepon" class="form-control" value="<?=htmlspecialchars($user['telepon'])?>"></div>
<div class="form-group"><label>Alamat</label><textarea name="alamat" class="form-control"><?=htmlspecialchars($user['alamat'])?></textarea></div>
<button type="submit" name="update_profile" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
</form></div></div>
<div class="card"><div class="card-header"><h3 class="card-title">Ubah Password</h3></div>
<div class="card-body"><form method="POST">
<div class="form-group"><label>Password Lama</label><input type="password" name="old_password" class="form-control" required></div>
<div class="form-group"><label>Password Baru</label><input type="password" name="new_password" class="form-control" required></div>
<div class="form-group"><label>Konfirmasi Password</label><input type="password" name="confirm_password" class="form-control" required></div>
<button type="submit" name="change_password" class="btn btn-warning"><i class="fas fa-key"></i> Ubah Password</button>
</form></div></div></div></div>
<script src="assets/js/script.js"></script></body></html>
