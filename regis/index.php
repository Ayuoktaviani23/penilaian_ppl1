<?php
require '../functions.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // samakan dengan login
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    // cek apakah username sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah dipakai!";
    } else {
        $query = "INSERT INTO users (username, password, role) 
                  VALUES ('$username', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi berhasil! Silakan login');document.location='login.php';</script>";
        } else {
            $error = "Gagal registrasi!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}
.container {
    width: 350px;
    margin: 80px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #1565c0;
    margin-bottom: 20px;
}
input, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #90caf9;
    border-radius: 8px;
}
button {
    width: 100%;
    padding: 10px;
    border: none;
    background: #1565c0;
    color: white;
    border-radius: 8px;
    cursor: pointer;
}
button:hover {
    background: #0d47a1;
}
.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="container">
    <h2>📝 Registrasi</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="kasir">Kasir</option>
        </select>
        <button type="submit" name="register">Daftar</button>
    </form>
    <p style="text-align:center;margin-top:10px;">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </p>
</div>

</body>
</html>
