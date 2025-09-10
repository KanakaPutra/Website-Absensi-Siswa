<?php
session_start();
include "../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

// cek guru
$query = mysqli_query($conn, "SELECT * FROM guru WHERE username='$username' LIMIT 1");
$data  = mysqli_fetch_assoc($query);

if ($data) {
    // password_hash / password_verify lebih aman
    if (password_verify($password, $data['password'])) {
        $_SESSION['id_guru']   = $data['id_guru'];
        $_SESSION['nama_guru'] = $data['nama_guru'];
        header("Location: dashboard.php");
    } else {
        echo "Password salah. <a href='index.php'>Kembali</a>";
    }
} else {
    echo "Username tidak ditemukan. <a href='index.php'>Kembali</a>";
}
?>
