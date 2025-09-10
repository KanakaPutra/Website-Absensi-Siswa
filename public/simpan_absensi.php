<?php
session_start();
if (!isset($_SESSION['id_guru'])) {
    header("Location: index.php");
    exit;
}
include "../config/database.php";

$id_guru   = $_SESSION['id_guru'];
$tanggal   = date("Y-m-d");
$keterangan = $_POST['keterangan']; // array siswa => status

foreach ($keterangan as $id_siswa => $status) {
    mysqli_query($conn, "INSERT INTO absensi (id_siswa, id_guru, tanggal, keterangan)
                         VALUES ('$id_siswa','$id_guru','$tanggal','$status')");
}

echo "Absensi berhasil disimpan. <a href='dashboard.php'>Kembali ke Dashboard</a>";
?>
