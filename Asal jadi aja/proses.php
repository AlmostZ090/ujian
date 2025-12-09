<?php
session_start();
require_once 'config.php';

if (isset($_POST['submit'])) {
    $mode = $_POST['mode'];
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama_lengkap']);
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    if (empty($nis) || empty($nama) || empty($kelas) || empty($jurusan)) {
        $_SESSION['error'] = "Semua field harus diisi!";
        
        if ($mode == 'tambah') {
            header('Location: tambah.php');
        } else {
            header("Location: edit.php?nis=$nis");
        }
        exit();
    }
    
    if ($mode == 'tambah') {
        $cek = "SELECT nis FROM siswa WHERE nis = '$nis'";
        $result = mysqli_query($koneksi, $cek);
        
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['error'] = "NIS sudah terdaftar!";
            header('Location: tambah.php');
            exit();
        }
        
        $sql = "INSERT INTO siswa (nis, nama_lengkap, kelas, jurusan) 
                VALUES ('$nis', '$nama', '$kelas', '$jurusan')";
        
        if (mysqli_query($koneksi, $sql)) {
            $_SESSION['pesan'] = "Data siswa berhasil ditambahkan!";
            header('Location: index.php');
        } else {
            $_SESSION['error'] = "Gagal menyimpan data!";
            header('Location: tambah.php');
        }
        
    } else if ($mode == 'edit') {
        $sql = "UPDATE siswa SET 
                nama_lengkap = '$nama',
                kelas = '$kelas',
                jurusan = '$jurusan'
                WHERE nis = '$nis'";
        
        if (mysqli_query($koneksi, $sql)) {
            $_SESSION['pesan'] = "Data siswa berhasil diperbarui!";
            header('Location: index.php');
        } else {
            $_SESSION['error'] = "Gagal memperbarui data!";
            header("Location: edit.php?nis=$nis");
        }
    }
} else {
    header('Location: index.php');
}
?>