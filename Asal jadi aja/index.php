<?php
session_start();
require_once 'config.php';

$query = "SELECT * FROM siswa ORDER BY nama_lengkap ASC";
$result = mysqli_query($koneksi, $query);
$total = mysqli_num_rows($result);

$pesan = "";
if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data</title>
    <style>
        body {
            font-family: Arial;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .header {
            background: #005effff;
            color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .pesan {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        
        .sukses {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .btn {
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 5px;
        }
        
        .btn-tambah {
            background: #28a745;
            color: white;
            margin-bottom: 20px;
        }
        
        .btn-edit {
            background: #007bff;
            color: white;
            padding: 5px 10px;
            font-size: 14px;
        }
        
        .btn-hapus {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            font-size: 14px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        
        th {
            background: #005effff;
            color: white;
        }
        
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        
    </style>
</head>
<body>

    <div class="header">
        <h1>Data</h1>
    </div>

    <?php if ($pesan): ?>
        <div class="pesan sukses"><?php echo $pesan; ?></div>
    <?php endif; ?>

    <a href="create.php" class="btn btn-tambah">+ Tambah Siswa Baru</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($total > 0): ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['nis']); ?></td>
                        <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                        <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
                        <td>
                            <a href="edit.php?nis=<?php echo $row['nis']; ?>" class="btn-edit">Edit</a>
                            <a href="hapus.php?nis=<?php echo $row['nis']; ?>" 
                               class="btn-hapus"
                               onclick="return confirm('Yakin hapus data <?php echo htmlspecialchars($row['nama_lengkap']); ?>?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px;">
                        Belum ada data. Silakan tambah data baru.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

<?php mysqli_close($koneksi); ?>