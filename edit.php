<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM user WHERE id=$id");
$user = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    
    // Update nama dan username
    mysqli_query($conn, "UPDATE user SET nama='$nama', username='$username' WHERE id=$id");
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Edit User</title>
</head>
<body>
    <div class="container">
        <h2>Edit Data User</h2>
        <form method="POST">
            <input type="text" name="nama" value="<?= $user['nama'] ?>" required>
            <input type="text" name="username" value="<?= $user['username'] ?>" required>
            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="dashboard.php" style="text-align:center; margin-top:10px;">Batal</a>
        </form>
    </div>
</body>
</html>