<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login'])) header("Location: login.php");

$users = mysqli_query($conn, "SELECT * FROM user");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Dashboard</title>
</head>
<body>
    <nav>
        <span>Tugas Web12</span>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="tambah.php">Tambah User</a>
            <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        </div>
    </nav>
    <div class="container">
        <h3>Selamat Datang, <?php echo $_SESSION['nama']; ?>! 👋</h3>
        <hr>
        <h4>Data User (CRUD)</h4>
        <table>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Aksi</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['username']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a> | 
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>