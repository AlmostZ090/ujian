<?php
session_start();
require_once 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <style>
        body {
            font-family: Arial;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
            
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }
        
        .btn-simpan {
            background: #28a745;
            color: white;
        }
        
        .btn-batal {
            background: #6c757d;
            color: white;
        }
        
        .pesan {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Tambah Data Baru</h1>
        <p>Isi form</p>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="pesan error">
            <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <form action="proses.php" method="POST">
        <input type="hidden" name="mode" value="tambah">
        
        <div class="form-group">
            <label>NIS</label>
            <input type="text" name="nis" placeholder="16 digit NIS" required>
        </div>
        
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" placeholder="Nama lengkap" required>
        </div>
        
        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label>Kelas</label>
                <select name="kelas" required>
                    <option value="">- Pilih Kelas -</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Jurusan</label>
                <select name="jurusan" required>
                    <option value="">- Pilih Jurusan -</option>
                    <option value="Teknik Informatika">Pemasaran</option>
                    <option value="DKV">DKV</option>
                    <option value="Teknik Komputer">MPLB</option>
                    <option value="PPLG">PPLG</option>
                    <option value="TKJ">TKJ</option>
                    <option value="Perhotelan">Perhotelan</option>
                </select>
            </div>
        </div>
        
        <div style="margin-top: 30px;">
            <button type="submit" name="submit" class="btn btn-simpan">Simpan Data</button>
            <a href="index.php" class="btn btn-batal">Kembali</a>
        </div>
    </form>

</body>
</html>