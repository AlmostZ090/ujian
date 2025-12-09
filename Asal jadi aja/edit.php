<?php
session_start();
require_once 'Config.php';

if (!isset($_GET['nis'])) {
    header('Location: index.php');
    exit();
}

$nis = $_GET['nis'];

$query = "SELECT * FROM siswa WHERE nis = '$nis'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit();
}

$siswa = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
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
        
        input[readonly] {
            background: #f2f2f2;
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
        
        .btn-update {
            background: #007bff;
            color: white;
        }
        
        .btn-batal {
            background: #6c757d;
            color: white;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Edit Data</h1>
        <p>Ubah data<?php echo htmlspecialchars($siswa['nama_lengkap']); ?></p>
    </div>

    <form action="proses.php" method="POST">
        <input type="hidden" name="mode" value="edit">
        
        <div class="form-group">
            <label>NIS (Nomor Induk Siswa)</label>
            <input type="text" name="nis" value="<?php echo htmlspecialchars($siswa['nis']); ?>" readonly>
        </div>
        
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" 
                   value="<?php echo htmlspecialchars($siswa['nama_lengkap']); ?>" required>
        </div>
        
        <div class="form-row">
            <div class="form-group" style="flex: 1;">
                <label>Kelas</label>
                <select name="kelas" required>
                    <option value="">- Pilih Kelas -</option>
                    <option value="X" <?php echo ($siswa['kelas'] == 'X') ? 'selected' : ''; ?>>X</option>
                    <option value="XI" <?php echo ($siswa['kelas'] == 'XI') ? 'selected' : ''; ?>>XI</option>
                    <option value="XII" <?php echo ($siswa['kelas'] == 'XII') ? 'selected' : ''; ?>>XII</option>
                </select>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Jurusan</label>
                <select name="jurusan" required>
                    <option value="">- Pilih Jurusan -</option>
                    <option value="Pemasaran" <?php echo ($siswa['jurusan'] == 'Pemasaran') ? 'selected' : ''; ?>>Pemasaran</option>
                    <option value="DKV" <?php echo ($siswa['jurusan'] == 'DKV') ? 'selected' : ''; ?>>DKV</option>
                    <option value="MPLB" <?php echo ($siswa['jurusan'] == 'MPLB') ? 'selected' : ''; ?>>MPLB</option>
                    <option value="PPLG" <?php echo ($siswa['jurusan'] == 'PPLG') ? 'selected' : ''; ?>>PPLG</option>
                    <option value="TKJ" <?php echo ($siswa['jurusan'] == 'TKJ') ? 'selected' : ''; ?>>TKJ</option>
                    <option value="Perhotelan" <?php echo ($siswa['jurusan'] == 'Perhotelan') ? 'selected' : ''; ?>>Perhotelann</option>
                </select>
            </div>
        </div>
        
        <div style="margin-top: 30px;">
            <button type="submit" name="submit" class="btn btn-update">Update Data</button>
            <a href="index.php" class="btn btn-batal">Kembali</a>
        </div>
    </form>

</body>
</html>

<?php mysqli_close($koneksi); ?>