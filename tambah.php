<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login'])) header("Location: login.php");

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO user (nama, username, password) VALUES ('$nama', '$username', '$password')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambah'); window.location='dashboard.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Tambah User</title>
</head>
<body>
    <nav>
        <span>APP LATIHAN</span>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="tambah.php">Tambah User</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    <div class="container">
        <h2>Tambah User Baru</h2>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="tambah">Simpan Data</button>
        </form>
    </div>
</body>
</html>