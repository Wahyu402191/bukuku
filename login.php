<?php
session_start();
require_once "config.php"; // Sertakan file konfigurasi koneksi ke database

// Cek apakah pengguna sudah login
if (isset($_SESSION['username'])) {
    if ($_SESSION['is_admin']) {
        header('Location: admin.php');
    } else {
        header('Location: home.php');
    }
    exit;
}

// Proses form jika ada pengiriman data POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil nilai yang dikirimkan dari form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query untuk memeriksa kredensial pengguna
    $sql = "SELECT id, username, password, is_admin FROM users WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    // Bind parameter ke statement SQL
    mysqli_stmt_bind_param($stmt, "s", $username);

    // Eksekusi statement
    mysqli_stmt_execute($stmt);

    // Ambil hasil query
    mysqli_stmt_store_result($stmt);

    // Bind hasil query ke variabel
    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $is_admin);

    // Periksa apakah username ditemukan
    if (mysqli_stmt_num_rows($stmt) == 1) {
        // Fetch hasil query
        mysqli_stmt_fetch($stmt);

        // Verifikasi password
        if (password_verify($password, $hashed_password)) {
            // Password benar, atur session
            $_SESSION['username'] = $username;
            $_SESSION['id'] = $id;
            $_SESSION['is_admin'] = $is_admin;

            // Redirect berdasarkan peran pengguna
            if ($is_admin) {
                header('Location: ../dashboard/index.php');
            } else {
                header('Location: home.php');
            }
            exit;
        } else {
            // Password salah
            $error = "Username or password is incorrect";
        }
    } else {
        // Username tidak ditemukan
        $error = "Username or password is incorrect";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <div class="container">
        <div class="left-section">
            <img src="https://i.ibb.co/f1cnZHB/image.png" alt="image" border="0">
        </div>
        <div class="right-section">
            <div class="form-container">
                <div class="header">
                    <h2>LOGIN</h2>
                </div>
                <?php if (isset($error)): ?>
                    <div class="error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="login.php" method="post">
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn-register">LOGIN</button>
                </form>
                <p>Don't have an account? <a href="signup.php">Sign up</a></p>
            </div>
        </div>
    </div>

    <!-- Masukkan script JavaScript dan library lainnya di sini -->

</body>
</html>
