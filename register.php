<?php
include 'koneksi.php';
if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO user (nama, username, password) VALUES ('$nama', '$username', '$password')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Register Berhasil!'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body>
    <div class="container">
        <h2 style="text-align:center">Register</h2>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Register</button>
        </form>
        <p style="text-align:center">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>