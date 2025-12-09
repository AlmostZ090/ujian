<?php
session_start();
require_once 'config.php';

if (!isset($_GET['nis'])) {
    header('Location: index.php');
    exit();
}

$nis = $_GET['nis'];

$query = "SELECT nama_lengkap FROM siswa WHERE nis = '$nis'";
$result = mysqli_query($koneksi, $query);
$siswa = mysqli_fetch_assoc($result);

$sql = "DELETE FROM siswa WHERE nis = '$nis'";

if (mysqli_query($koneksi, $sql)) {
    $_SESSION['pesan'] = "Data " . $siswa['nama_lengkap'] . " berhasil dihapus!";
} else {
    $_SESSION['pesan'] = "Gagal menghapus data!";
}

header('Location: index.php');
exit();
?>